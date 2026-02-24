{{--
    VIEW - Edit Post Form

    This view displays a form for editing an existing post.
    Data flow: Route → PostController@edit → Model finds post → View displays form
--}}

<x-layout>
    <x-slot:heading>
        ✏️ Edit Post: {{ $post->title }}
    </x-slot:heading>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-8">
            {{--
                FORM ACTION EXPLANATION:
                - Form submits to PUT /posts/{id}
                - This matches Route::resource('posts', PostController::class)
                - Route directs to PostController@update (not @edit)
                - @method('PUT') tells Laravel this is a PUT request
                - @csrf adds CSRF token for security
            --}}
            <form action="{{ route('posts.update', $post->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Title field --}}
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                        Post Title
                    </label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Enter post title"
                        value="{{ old('title', $post->title) }}"
                        required
                    >
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Author field --}}
                <div>
                    <label for="author" class="block text-sm font-medium text-gray-700 mb-2">
                        Author Name
                    </label>
                    <input
                        type="text"
                        id="author"
                        name="author"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Your name"
                        value="{{ old('author', $post->author) }}"
                        required
                    >
                    @error('author')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Content field --}}
                <div>
                    <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                        Post Content
                    </label>
                    <textarea
                        id="content"
                        name="content"
                        rows="10"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Write your post content here..."
                        required
                    >{{ old('content', $post->content) }}</textarea>
                    @error('content')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Form actions --}}
                <div class="flex gap-4">
                    <button
                        type="submit"
                        class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg font-medium"
                    >
                        ✓ Update Post
                    </button>
                    <a
                        href="{{ route('posts.show', $post->id) }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg font-medium"
                    >
                        ✕ Cancel
                    </a>
                </div>
            </form>

            {{-- Info box explaining the data flow --}}
            <div class="mt-8 bg-green-50 border border-green-200 rounded-lg p-4">
                <h3 class="font-bold text-green-900 mb-2">📊 Data Flow for Update:</h3>
                <ol class="text-sm text-green-800 space-y-1">
                    <li>1️⃣ Route loads edit form: GET /posts/{{ $post->id }}/edit</li>
                    <li>2️⃣ PostController@edit calls Post::find({{ $post->id }})</li>
                    <li>3️⃣ Model returns the post from database</li>
                    <li>4️⃣ Controller passes to view: view('posts.edit', ['post' => $post])</li>
                    <li>5️⃣ View displays form with current post data</li>
                    <li>6️⃣ You modify the form and submit</li>
                    <li>7️⃣ Form submits to PUT /posts/{{ $post->id }}</li>
                    <li>8️⃣ PostController@update validates and calls $post->update()</li>
                    <li>9️⃣ Model updates the database record</li>
                    <li>🔟 Controller redirects back to show page</li>
                </ol>
            </div>
        </div>
    </div>
</x-layout>

