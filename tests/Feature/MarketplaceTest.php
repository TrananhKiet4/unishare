<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_cleanup_hides_only_seeded_products_and_keeps_existing_chats(): void
    {
        $demo = User::factory()->create(['email' => 'demo@unishare.example']);
        $student = User::factory()->create();
        $product = [
            'title' => 'Laptop ASUS i3', 'description' => 'Máy học tập', 'category' => 'electronics',
            'region' => 'Hà Nội', 'condition' => 'used', 'type' => 'sale', 'price' => 4500000,
        ];
        $sample = $demo->listings()->create([...$product, 'images' => ['demo/laptop.webp']]);
        $real = $student->listings()->create([...$product, 'images' => []]);
        $conversation = Conversation::create([
            'listing_id' => $sample->id, 'buyer_id' => $student->id, 'last_message_at' => now(),
        ]);
        $conversation->messages()->create(['sender_id' => $student->id, 'body' => 'Tin nhắn đã gửi.']);
        $student->savedListings()->attach($sample);

        $migration = require database_path('migrations/2026_12_12_000002_archive_demo_listings.php');
        $migration->up();

        $this->assertSoftDeleted($sample);
        $this->assertNotSoftDeleted($real);
        $this->actingAs($student)->get(route('listings.index'))->assertOk()->assertSee($real->title);
        $this->get(route('listings.show', $sample))->assertNotFound();
        $this->get(route('listings.saved'))->assertOk()->assertDontSee($sample->title);
        $this->get(route('messages.show', $conversation))->assertOk()->assertSee('Tin nhắn đã gửi.');
    }

    public function test_registration_requires_a_school_email(): void
    {
        $registration = [
            'name' => 'Sinh viên UniShare',
            'password' => 'test-password',
            'password_confirmation' => 'test-password',
        ];

        foreach (['sv@gmail.com', 'sv@truong.edu.vn.example', 'sv@truongedu.vn', 'sv@edu.vn'] as $email) {
            $this->from(route('register'))->post(route('register'), [...$registration, 'email' => $email])
                ->assertRedirect(route('register'))
                ->assertSessionHasErrors(['email' => 'Vui lòng dùng email sinh viên có đuôi .edu.vn.']);
            $this->assertGuest();
        }

        $this->assertDatabaseCount('users', 0);
        $this->post(route('register'), [...$registration, 'email' => 'SV@TRUONG.EDU.VN'])->assertRedirect(route('home'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'sv@truong.edu.vn']);
    }

    public function test_registration_posting_and_market_filters(): void
    {
        Storage::fake('local');
        $this->get(route('listings.create'))->assertRedirect(route('login'));
        $this->post(route('register'), [
            'name' => 'Sinh viên UniShare',
            'email' => 'sv@truong.edu.vn',
            'password' => 'test-password',
            'password_confirmation' => 'test-password',
        ])->assertRedirect(route('listings.create'));
        $this->assertAuthenticated();
        $this->get(route('listings.create'))->assertOk();

        foreach (['sale', 'swap', 'rent'] as $type) {
            $payload = [
                'title' => "Laptop mẫu $type",
                'description' => 'Máy dùng để học tập.',
                'category' => 'electronics',
                'region' => $type === 'rent' ? 'Đà Nẵng' : 'Thủ Đức',
                'condition' => 'like-new',
                'type' => $type,
                'price' => 150000,
                'rental_unit' => 'day',
                'swap_for' => 'Giáo trình',
                'images' => [UploadedFile::fake()->image('san-pham.jpg', 120, 100)],
            ];
            $this->post(route('listings.store'), $payload)->assertSessionHasNoErrors();
            $listing = Listing::where('type', $type)->sole();
            Storage::disk('local')->assertExists($listing->images[0]);
            $this->get(route('listings.show', $listing))->assertOk()->assertSee($listing->title);
            $this->get(route('listings.image', [$listing, 0]))->assertOk()->assertHeader('Content-Type', 'image/jpeg');
        }

        $this->assertDatabaseHas('listings', ['type' => 'swap', 'price' => null, 'rental_unit' => null, 'swap_for' => 'Giáo trình']);
        $this->get(route('listings.index', ['q' => 'Laptop', 'category' => 'electronics', 'region' => 'Đà Nẵng', 'type' => 'rent', 'price' => '100-500']))
            ->assertOk()->assertSee('Laptop mẫu rent')->assertDontSee('Laptop mẫu sale');
        $this->get(route('listings.index', ['q' => '%']))->assertOk()->assertSee('Chưa tìm thấy sản phẩm');
    }

    public function test_messages_and_listing_changes_are_limited_to_the_right_users(): void
    {
        $owner = User::factory()->create();
        $buyer = User::factory()->create();
        $outsider = User::factory()->create();
        $listing = $owner->listings()->create([
            'title' => 'Giáo trình', 'description' => 'Còn mới.', 'category' => 'books',
            'region' => 'Hà Nội', 'condition' => 'new', 'type' => 'sale', 'price' => 80000, 'images' => [],
        ]);

        $this->actingAs($buyer)->put(route('listings.save', $listing))->assertRedirect();
        $this->get(route('listings.saved'))->assertOk()->assertSee('Giáo trình');
        $this->patch(route('listings.status', $listing), ['status' => 'closed'])->assertForbidden();
        $this->post(route('messages.start', $listing), ['body' => 'Bạn còn sách không?'])->assertRedirect();
        $thread = Conversation::sole();
        $this->get(route('messages.show', $thread))->assertOk()->assertSee('Bạn còn sách không?');

        $this->actingAs($outsider)->get(route('messages.show', $thread))->assertNotFound();
        $this->post(route('messages.reply', $thread), ['body' => 'Khách lạ'])->assertNotFound();
        $this->actingAs($owner)->get(route('notifications'))->assertOk()->assertSee('Bạn còn sách không?');
        $this->get(route('messages.show', $thread))->assertOk();
        $this->assertNotNull($thread->messages()->firstOrFail()->read_at);
        $this->post(route('messages.reply', $thread), ['body' => 'Mình còn sách.'])->assertRedirect(route('messages.show', $thread));
        $this->patch(route('listings.status', $listing), ['status' => 'closed'])->assertRedirect();
        $this->get(route('listings.index'))->assertOk()->assertDontSee('Giáo trình');
        $this->post(route('messages.start', $listing), ['body' => 'Tin của mình'])->assertForbidden();

        $this->actingAs($buyer)->post(route('messages.start', $listing), ['body' => 'Tin đã đóng'])->assertConflict();
        $this->get(route('messages.show', $thread))->assertOk()->assertSee('Mình còn sách.');
        $this->assertDatabaseCount('messages', 2);
    }

    public function test_imagekit_stores_and_serves_product_images(): void
    {
        config([
            'services.imagekit.listing_storage' => 'imagekit',
            'services.imagekit.private_key' => 'test-key',
        ]);
        Http::preventStrayRequests();
        $remoteUrl = 'https://ik.imagekit.io/unishare/listings/product.jpg';
        Http::fake([
            'https://upload.imagekit.io/api/v1/files/upload' => Http::response(['fileId' => 'photo-1', 'url' => $remoteUrl]),
        ]);

        $this->actingAs(User::factory()->create())->post(route('listings.store'), [
            'title' => 'Máy ảnh', 'description' => 'Ảnh sản phẩm.', 'category' => 'electronics',
            'region' => 'Hà Nội', 'condition' => 'used', 'type' => 'sale', 'price' => 500000,
            'images' => [UploadedFile::fake()->image('photo.jpg')],
        ])->assertSessionHasNoErrors();

        $listing = Listing::sole();
        $this->assertSame([['file_id' => 'photo-1', 'url' => $remoteUrl]], $listing->images);
        $this->get(route('listings.show', $listing))->assertOk()->assertSee($remoteUrl);
        $this->get(route('listings.image', [$listing, 0]))->assertNotFound();
        Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Basic '.base64_encode('test-key:'))
            && str_contains($request->body(), '/unishare/listings'));
    }

    public function test_imagekit_discards_earlier_uploads_when_another_image_fails(): void
    {
        config([
            'services.imagekit.listing_storage' => 'imagekit',
            'services.imagekit.private_key' => 'test-key',
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'https://upload.imagekit.io/api/v1/files/upload' => Http::sequence()
                ->push(['fileId' => 'photo-1', 'url' => 'https://ik.imagekit.io/unishare/listings/product.jpg'])
                ->push([], 503),
            'https://api.imagekit.io/v1/files/photo-1' => Http::response(status: 204),
        ]);

        $this->actingAs(User::factory()->create())->post(route('listings.store'), [
            'title' => 'Máy ảnh', 'description' => 'Ảnh sản phẩm.', 'category' => 'electronics',
            'region' => 'Hà Nội', 'condition' => 'used', 'type' => 'sale', 'price' => 500000,
            'images' => [UploadedFile::fake()->image('first.jpg'), UploadedFile::fake()->image('second.jpg')],
        ])->assertSessionHasErrors('images');

        $this->assertDatabaseCount('listings', 0);
        Http::assertSent(fn ($request) => $request->method() === 'DELETE'
            && $request->url() === 'https://api.imagekit.io/v1/files/photo-1');
    }
}
