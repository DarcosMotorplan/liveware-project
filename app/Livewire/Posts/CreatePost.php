<?php

namespace App\Livewire\Posts;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class CreatePost extends Component
{
    
    public $title = 'Post title...';
    public $user;
    public function render()
    {
        $this->user = User::find(1);
        return view('livewire.posts.create-post', [
            'author' => $this->user->name,null,
        ]);
    }
}
