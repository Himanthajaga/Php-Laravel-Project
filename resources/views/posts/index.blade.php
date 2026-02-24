{{--
    VIEW LAYER - Presentation & Display

    Views render data received from Controller into HTML.
    The Controller passes data, the View displays it.

    In MVC: CONTROLLER passes data to VIEW for rendering
--}}

<x-layout>
    <x-slot:heading>
        📚 All Posts
    </x-slot:heading>

    {{-- Title section --}}
    <div class="mb-8">
        <h1 class="text-4xl font-bold">Blog Posts</h1>
        <p class="text-gray-600 mt-2">Read our latest articles</p>
    </div>

    {{-- Create new post button --}}
    <div class="mb-6">
        <a href="{{ route('posts.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg">
            + Create New Post
        </a>
    </div>

    {{--
        DATA FLOW TO THIS VIEW:
        1. User requests GET /posts
        2. Route directs to PostController@index
        3. Controller calls Post::all() to get all posts from database
        4. Controller passes data: view('posts.index', ['posts' => $posts])
        5. View receives $posts variable (contains all Post objects)
        6. View loops through $posts and displays each post
    --}}

    {{-- Display posts or empty message --}}
    @if($posts->isEmpty())
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
            <p>No posts yet. <a href="{{ route('posts.create') }}" class="underline">Create one!</a></p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {{-- Loop through each post --}}
            @foreach($posts as $post)
                <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                    {{-- Post title --}}
                    <h2 class="text-2xl font-bold mb-2">{{ $post->title }}</h2>

                    {{-- Post metadata --}}
                    <p class="text-gray-600 text-sm mb-4">
                        By <strong>{{ $post->author }}</strong>
                        on {{ $post->created_at->format('M d, Y') }}
                    </p>

                    {{-- Post excerpt --}}
                    <p class="text-gray-700 mb-4">
                        {{ Str::limit($post->content, 150) }}
                    </p>

                    {{-- Action links --}}
                    <div class="flex gap-2">
                        <a href="{{ route('posts.show', $post->id) }}" class="text-blue-500 hover:underline">
                            Read More
                        </a>
                        <a href="{{ route('posts.edit', $post->id) }}" class="text-green-500 hover:underline">
                            Edit
                        </a>
                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline" onclick="return confirm('Delete this post?')">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</x-layout>

