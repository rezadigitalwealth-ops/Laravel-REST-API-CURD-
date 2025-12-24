<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\Response;
use Illuminate\Support\Facades\Log;

class PostPolicy
{

    public function modify(User $user, Post $post)
    {
        Log::info('Post modify authorization check', [
            'user_id' => $user->id,
            'post_id' => $post->id,
            'post_owner_id' => $post->user_id,
            'authorized' => $user->id === $post->user_id,
        ]);

        return $user->id === $post->user_id
            ? Response::allow()
            : Response::deny('You are not allowed to modify this post.');
    }
}
