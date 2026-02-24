{{--
    VIEW - Create New Post Form

    This view displays a form for creating a new post.
    Data flow: Route → PostController@create → View returns form
--}}

<x-layout>
    <x-slot:heading>
        ✍️ Create New Post
    </x-slot:heading>

    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-8">
            {{--
                FORM ACTION EXPLANATION:
                - Form submits to POST /posts
                - This matches Route::resource('posts', PostController::class)
                - Route directs to PostController@store (not @create)
                - @csrf adds CSRF token for security
            --}}
            <form action="{{ route('posts.store') }}" method="POST" class="space-y-6">
                @csrf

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
                        value="{{ old('title') }}"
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
                        value="{{ old('author') }}"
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
                    >{{ old('content') }}</textarea>
                    @error('content')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Form actions --}}
                <div class="flex gap-4">
                    <button
                        type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2 rounded-lg font-medium"
                    >
                        ✓ Create Post
                    </button>
                    <a
                        href="{{ route('posts.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg font-medium"
                    >
                        ✕ Cancel
                    </a>
                </div>
            </form>

            {{-- Info box explaining the data flow --}}
            <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h3 class="font-bold text-blue-900 mb-2">📊 Data Flow:</h3>
                <ol class="text-sm text-blue-800 space-y-1">
                    <li>1️⃣ You fill out this form</li>
                    <li>2️⃣ Form submits to POST /posts (Route)</li>
                    <li>3️⃣ Route directs to PostController@store (Controller)</li>
                    <li>4️⃣ Controller validates the data</li>
                    <li>5️⃣ Controller calls Post::create() (Model)</li>
                    <li>6️⃣ Model inserts data into database</li>
                    <li>7️⃣ Controller redirects to show the new post</li>
                </ol>
            </div>
        </div>
    </div>
</x-layout>

