<?php

use App\Livewire\Posts\CreatePost;
use App\Livewire\UserProfile;
use Illuminate\Support\Facades\Route;

Route::get('/', CreatePost::class)->name('create-post');
