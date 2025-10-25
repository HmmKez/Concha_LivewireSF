<div class="max-w-lg mx-auto mt-10 bg-white p-6 rounded shadow text-black">
    <h2 class="text-2xl font-bold mb-4">Create New Post</h2>

    @if (session()->has('message'))
        <div class="bg-green-100 text-green-700 p-2 mb-3 rounded">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="save">
        <div class="mb-3">
            <label class="block font-semibold mb-1">Title</label>
            <input type="text" wire:model="title" class="w-full border px-3 py-2 rounded">
            @error('title') <small class="text-red-500">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="block font-semibold mb-1">Content</label>
            <textarea wire:model="content" rows="5" class="w-full border px-3 py-2 rounded"></textarea>
            @error('content') <small class="text-red-500">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Save Post
        </button>

        <a href="{{ route('posts.index') }}" 
           class="ml-3 text-gray-600 hover:underline">
           Cancel
        </a>
    </form>
</div>
