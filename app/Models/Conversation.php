<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Conversation extends Model
{
    protected $fillable = ['listing_id', 'buyer_id', 'last_message_at'];

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class)->withTrashed();
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    public function scopeForParticipant(Builder $query, int $id): Builder
    {
        return $query->where(fn (Builder $threads) => $threads->where('buyer_id', $id)
            ->orWhereHas('listing', fn (Builder $listings) => $listings->where('user_id', $id)));
    }

    public function includes(User $user): bool
    {
        return $this->buyer_id === $user->id || $this->listing->user_id === $user->id;
    }

    public function otherParticipant(User $user): User
    {
        return $this->buyer_id === $user->id ? $this->listing->user : $this->buyer;
    }
}
