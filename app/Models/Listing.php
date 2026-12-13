<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Listing extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', 'description', 'category', 'region', 'condition', 'type',
        'price', 'rental_unit', 'swap_for', 'images', 'closed_at',
    ];

    protected function casts(): array
    {
        return ['images' => 'array', 'closed_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function imageUrl(int $index = 0): ?string
    {
        $image = $this->images[$index] ?? null;

        if (is_array($image)) {
            return $image['url'] ?? null;
        }

        return is_string($image) ? route('listings.image', [$this, $index]) : null;
    }

    public function priceLabel(): string
    {
        if ($this->type === 'swap') {
            return 'Trao đổi';
        }

        $amount = number_format($this->price, 0, ',', '.').' ₫';
        $unit = config('marketplace.rental_units')[$this->rental_unit] ?? null;

        return $unit ? "$amount / $unit" : $amount;
    }
}
