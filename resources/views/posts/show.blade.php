{{--
    VIEW - Show Single Post

    This view displays a single post.
    Data flow: Route → PostController@show → Model finds post → View displays it
--}}

<x-layout>
    <x-slot:heading>
        📖 {{ $post->title }}
    </x-slot:heading>

    <div class="max-w-2xl mx-auto">
        {{-- Post header --}}
        <article class="bg-white rounded-lg shadow-md p-8">
            <h1 class="text-4xl font-bold mb-4">{{ $post->title }}</h1>

            {{-- Post metadata --}}
            <div class="border-b pb-4 mb-6 text-gray-600">
                <p><strong>Author:</strong> {{ $post->author }}</p>
                <p><strong>Published:</strong> {{ $post->created_at->format('F j, Y \a\t g:i a') }}</p>
                @if($post->updated_at != $post->created_at)
                    <p><strong>Updated:</strong> {{ $post->updated_at->format('F j, Y \a\t g:i a') }}</p>
                @endif
            </div>

            {{-- Post content --}}
            <div class="prose max-w-none mb-8">
                <p class="text-lg text-gray-800 leading-relaxed whitespace-pre-wrap">
                    {{ $post->content }}
                </p>
            </div>

            {{-- Action buttons --}}
            <div class="border-t pt-6 flex gap-4">
                <a href="{{ route('posts.edit', $post->id) }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                    ✎ Edit
                </a>

                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded" onclick="return confirm('Are you sure?')">
                        🗑 Delete
                    </button>
                </form>

                <a href="{{ route('posts.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                    ← Back to Posts
                </a>
            </div>
        </article>
    </div>
</x-layout>

