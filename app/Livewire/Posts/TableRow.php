<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;


class TableRow extends Component
{

    public Post $post;

    public function archive() {
        $this->post->update(['is_archived' => true]);
    }


    public function delete()
    {
        $this->post->delete();
    }
}
