<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class ListingImages
{
    public function store(UploadedFile $image): array|string
    {
        if (config('services.imagekit.listing_storage') === 'local') {
            return $image->store('listing-images', 'local')
                ?: throw new RuntimeException('Không thể lưu ảnh tin đăng.');
        }

        $key = config('services.imagekit.private_key');
        if (config('services.imagekit.listing_storage') !== 'imagekit' || ! is_string($key) || trim($key) === '') {
            throw new RuntimeException('Dịch vụ lưu ảnh chưa được cấu hình.');
        }

        $name = Str::uuid().'.'.$image->extension();

        try {
            $response = Http::withBasicAuth($key, '')->withoutRedirecting()
                ->connectTimeout(5)->timeout(20)
                ->attach('file', $image->getContent(), $name)
                ->post('https://upload.imagekit.io/api/v1/files/upload', [
                    'fileName' => $name,
                    'folder' => config('services.imagekit.folder'),
                ]);
        } catch (ConnectionException) {
            Log::warning('Could not connect to ImageKit for a listing image.');
            throw new RuntimeException('Không thể kết nối dịch vụ lưu ảnh. Vui lòng thử lại.');
        }

        $fileId = $response->json('fileId');
        $url = $response->json('url');

        if (! $response->successful() || ! is_string($fileId) || $fileId === '' ||
            ! is_string($url) || ! str_starts_with($url, 'https://') || ! filter_var($url, FILTER_VALIDATE_URL)) {
            Log::warning('ImageKit did not return a listing image.', ['status' => $response->status()]);
            throw new RuntimeException('Không thể lưu ảnh tin đăng. Vui lòng thử lại.');
        }

        return ['file_id' => $fileId, 'url' => $url];
    }

    public function discard(array|string $image): void
    {
        try {
            if (is_string($image)) {
                Storage::disk('local')->delete($image);

                return;
            }

            $response = Http::withBasicAuth(config('services.imagekit.private_key'), '')
                ->withoutRedirecting()->connectTimeout(4)->timeout(8)
                ->delete('https://api.imagekit.io/v1/files/'.rawurlencode($image['file_id']));

            if (! $response->successful() && ! $response->notFound()) {
                Log::warning('Could not discard an uncommitted ImageKit file.', ['file_id' => $image['file_id'], 'status' => $response->status()]);
            }
        } catch (Throwable) {
            Log::warning('Could not discard an uncommitted listing image.', ['image' => $image['file_id'] ?? $image]);
        }
    }
}
