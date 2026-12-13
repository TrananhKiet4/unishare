<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Services\ListingImages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $filters = [];
        foreach (['q', 'category', 'region', 'type', 'sort', 'price'] as $key) {
            $value = $request->query($key);
            $filters[$key] = is_string($value) ? Str::limit(trim($value), 100, '') : '';
        }
        $categories = config('marketplace.categories');
        $types = config('marketplace.types');
        $filters['category'] = isset($categories[$filters['category']]) ? $filters['category'] : '';
        $filters['type'] = isset($types[$filters['type']]) ? $filters['type'] : '';
        $filters['sort'] = in_array($filters['sort'], ['price-asc', 'price-desc'], true) ? $filters['sort'] : '';
        $filters['price'] = in_array($filters['price'], ['under-100', '100-500', 'over-500'], true) ? $filters['price'] : '';

        $query = Listing::whereNull('closed_at')->with('user');

        if ($filters['q'] !== '') {
            $term = $this->contains($filters['q']);
            $query->where(function ($query) use ($term) {
                $query->whereRaw("title LIKE ? ESCAPE '!'", [$term])
                    ->orWhereRaw("description LIKE ? ESCAPE '!'", [$term]);
            });
        }

        if ($filters['region'] !== '') {
            $query->whereRaw("region LIKE ? ESCAPE '!'", [$this->contains($filters['region'])]);
        }

        foreach (['category', 'type'] as $field) {
            if ($filters[$field] !== '') {
                $query->where($field, $filters[$field]);
            }
        }

        match ($filters['price']) {
            'under-100' => $query->where('price', '<', 100000),
            '100-500' => $query->whereBetween('price', [100000, 500000]),
            'over-500' => $query->where('price', '>', 500000),
            default => null,
        };

        if ($filters['sort'] !== '') {
            $query->orderByRaw('price IS NULL')->orderBy('price', $filters['sort'] === 'price-asc' ? 'asc' : 'desc');
        }

        $listings = $query->latest()->orderByDesc('id')->paginate(12)->appends(array_filter($filters, fn ($value) => $value !== ''));
        $regions = Listing::whereNull('closed_at')->distinct()->orderBy('region')->limit(100)->pluck('region');

        $savedIds = $request->user()?->savedListings()->whereIn('listings.id', $listings->pluck('id'))->pluck('listings.id')->all() ?? [];

        return view('market.index', compact('listings', 'filters', 'categories', 'types', 'regions', 'savedIds'));
    }

    public function show(Listing $listing)
    {
        $savedIds = auth()->user()?->savedListings()->where('listings.id', $listing->id)->pluck('listings.id')->all() ?? [];

        return view('market.show', ['listing' => $listing->load('user'), 'savedIds' => $savedIds]);
    }

    public function intent(Listing $listing, string $action)
    {
        return redirect(route('listings.show', $listing).'#'.$action);
    }

    public function saved(Request $request)
    {
        $listings = $request->user()->savedListings()->with('user')->orderByPivot('created_at', 'desc')->orderByDesc('listings.id')->paginate(12);
        $savedIds = $listings->pluck('id')->all();

        return view('market.saved', compact('listings', 'savedIds'));
    }

    public function save(Request $request, Listing $listing)
    {
        DB::table('saved_listings')->upsert(
            ['user_id' => $request->user()->id, 'listing_id' => $listing->id, 'created_at' => now(), 'updated_at' => now()],
            ['user_id', 'listing_id'],
            ['updated_at'],
        );

        return back()->with('status', 'Đã lưu tin.');
    }

    public function unsave(Request $request, Listing $listing)
    {
        $request->user()->savedListings()->detach($listing);

        return back()->with('status', 'Đã bỏ lưu tin.');
    }

    public function mine(Request $request)
    {
        $listings = $request->user()->listings()->latest()->orderByDesc('id')->paginate(15);

        return view('market.mine', compact('listings'));
    }

    public function store(Request $request, ListingImages $images)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:4000'],
            'category' => ['required', Rule::in(array_keys(config('marketplace.categories')))],
            'region' => ['required', 'string', 'max:100'],
            'condition' => ['required', Rule::in(array_keys(config('marketplace.conditions')))],
            'type' => ['required', Rule::in(array_keys(config('marketplace.types')))],
            'price' => ['exclude_if:type,swap', 'required', 'integer', 'min:0', 'max:2000000000'],
            'rental_unit' => ['exclude_unless:type,rent', 'required', Rule::in(array_keys(config('marketplace.rental_units')))],
            'swap_for' => ['exclude_unless:type,swap', 'required', 'string', 'max:200'],
            'images' => ['required', 'array', 'min:1', 'max:5'],
            'images.*' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:max_width=8000,max_height=8000'],
        ]);

        $stored = [];

        try {
            foreach ($data['images'] as $image) {
                $stored[] = $images->store($image);
            }
        } catch (RuntimeException $exception) {
            foreach ($stored as $image) {
                $images->discard($image);
            }

            throw ValidationException::withMessages(['images' => $exception->getMessage()]);
        }

        try {
            $listing = $request->user()->listings()->create([...$data, 'images' => $stored]);
        } catch (Throwable $exception) {
            foreach ($stored as $image) {
                $images->discard($image);
            }

            throw $exception;
        }

        return redirect()->route('listings.show', $listing)->with('status', 'Đã đăng tin của bạn.');
    }

    public function image(Listing $listing, int $index)
    {
        $path = $listing->images[$index] ?? '';
        abort_unless(is_string($path) && str_starts_with($path, 'listing-images/') && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, headers: [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function updateStatus(Request $request, Listing $listing)
    {
        abort_unless($request->user()->id === $listing->user_id, 403);
        $request->validate(['status' => ['required', Rule::in(['open', 'closed'])]]);
        $closed = $request->input('status') === 'closed';

        $listing->update(['closed_at' => $closed ? now() : null]);

        return back()->with('status', $closed ? 'Đã đóng tin.' : 'Đã mở lại tin.');
    }

    private function contains(string $value): string
    {
        return '%'.strtr($value, ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
    }
}
