<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Post;

class CreatePost extends Component
{
    public $title;
    public $content;

    protected $rules = [
        'title' => 'required|string|max:255',
        'content' => 'required|string',
    ];

    public function save()
    {
        $this->validate();

        Auth::user()->posts()->create([
            'title' => $this->title,
            'content' => $this->content,
            'author' => Auth::user()->name, 
        ]);

        session()->flash('message', 'Post created successfully!');
        $this->reset(['title', 'content']);
    }

    public function render()
    {
        return view('livewire.posts.create-post');
    }
}