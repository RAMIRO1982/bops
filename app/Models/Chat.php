<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chat extends Model
{
    use HasFactory;

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function getRecipient(): User|null
    {
        return $this->users->where('id', '!=', auth()->id())->first();
    }

    public static function getInstance(User $seller): Chat
    {
        $chat = self::whereHas('users', function ($query) {
            $query->where('user_id', auth()->id());
        })->whereHas('users', function ($query) use ($seller) {
            $query->where('user_id', $seller->id);
        })->first();

        if (! $chat) {
            $chat = self::create();
            $chat->users()->attach([auth()->id(), $seller->id]);
        }

        return $chat;
    }

    public static function getSeller(Company $company): User|null
    {
        $seller = $company->sellers()->first();

        if(!isset($seller)) {
            $seller = User::where('email', 'contactoproveedor@bops.com.co')->first();
        }

        return $seller;
    }
}
