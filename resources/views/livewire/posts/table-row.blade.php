<tr class="{{ $post->is_archived ? 'bg-gray-200 border border-black text-gray-400' : '' }}">
    <td class="px-2 py-1 whitespace-normal text-center">{{ $post->id }}</td>
    <td class="px-2 py-1 whitespace-normal text-center">{{ $post->title }}</td>
    <td class="px-2 py-1 whitespace-normal max-w-xs truncate" title="{{ $post->content }}">{{ $post->content }}</td>
    <td class="px-2 py-1 whitespace-normal text-center">{{ $post->user->name ?? 'Anonymous' }}</td>
    <td class="px-2 py-1 whitespace-normal text-center">
        <a href="#"
            wire:click="archive"
            onclick="confirm('Are you sure you want to archive this post?') || event.stopImmediatePropagation()"
            class="text-blue-600 hover:underline border px-3 py-1 bg-blue-100 hover:bg-blue-300 rounded">
            Archive
        </a>

        <a href="#"
            wire:click="$parent.delete({{ $post->id }})"
            onclick="confirm('Are you sure you want to delete this post?') || event.stopImmediatePropagation()"
            class="text-red-600 hover:underline border px-3 py-1 bg-red-100 hover:bg-red-300 rounded ml-2">
            Delete
        </a>
    </td>
</tr>
