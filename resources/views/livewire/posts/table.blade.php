<div class="max-w-full overflow-x-auto p-2">
    <div class="flex justify-between items-center mb-4">
        <p class="text-blue-500 text-xl font-bold">Post Table</p>

        <a href="{{ route('posts.create-post') }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
           + Create New Post
        </a>
    </div>

    <table class="min-w-full divide-y divide-gray-200 table-auto border border-gray-300">
        <thead class="bg-gray-800 text-white">
            <tr>
                <th class="border px-2 py-1 text-center w-12">ID</th>
                <th class="border px-2 py-1 text-center w-40">Title</th>
                <th class="border px-2 py-1 text-center w-64">Content</th>
                <th class="border px-2 py-1 text-center w-32">Author</th>
                <th class="border px-2 py-1 text-center w-48">Actions</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-200">
            @foreach ($posts as $post)
                @livewire('posts.table-row', ['post' => $post], key($post->id))
            @endforeach
        </tbody>
    </table>
</div>
