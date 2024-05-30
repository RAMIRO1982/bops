<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\User;

class ChatController extends Controller
{
    public function index()
    {
        return view('chat');
    }

    public function open($userId)
    {
        $chat = Chat::whereHas('users', function ($query) use ($userId) {
            $query->where('user_id', auth()->id());
        })->whereHas('users', function ($query) use ($userId) {
            $query->where('user_id', $userId);
        })->first();

        if (! $chat) {
            $chat = Chat::create();
            $chat->users()->attach([auth()->id(), $userId]);
        }

        return view('chat', compact('chat'));
    }
}
