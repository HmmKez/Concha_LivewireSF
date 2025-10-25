<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;

class Table extends Component
{
    
    public $posts;

    public function delete($postId)
    {
        $post = Post::find($postId);
        $post->delete();
    }
    

    public function render()
    {
        $this->posts = Post::all();
        return view('livewire.posts.table');
    }
}
