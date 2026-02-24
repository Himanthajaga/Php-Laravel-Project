<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * MVC ARCHITECTURE EXAMPLE - DATA FLOW DEMONSTRATION
     *
     * This controller demonstrates how data flows through the MVC layers:
     * ROUTE → CONTROLLER → MODEL → VIEW
     */

    /**
     * 🔴 STEP 1: Display a listing of posts (INDEX action)
     *
     * REQUEST: GET /posts
     * FLOW: Route → Controller (HERE) → Model → View
     */
    public function index()
    {
        // CONTROLLER CALLS MODEL
        // The Model handles all database operations
        $posts = Post::all(); // SELECT * FROM posts

        // CONTROLLER PASSES DATA TO VIEW
        // The View will receive $posts and render HTML
        return view('posts.index', ['posts' => $posts]);

        /* DATA FLOW:
         * 1. User requests GET /posts
         * 2. Router directs to PostController@index
         * 3. Controller calls Post::all() (Model)
         * 4. Model queries database
         * 5. Model returns array of Post objects
         * 6. Controller passes to view: view('posts.index', ['posts' => $posts])
         * 7. View loops through $posts and renders HTML
         * 8. HTML sent to browser
         */
    }

    /**
     * 🟢 STEP 2: Show form for creating new post (CREATE action)
     *
     * REQUEST: GET /posts/create
     * FLOW: Route → Controller (HERE) → View
     */
    public function create()
    {
        // Just return the form view (no data from Model needed)
        return view('posts.create');
    }

    /**
     * 🟡 STEP 3: Store newly created post in database (STORE action)
     *
     * REQUEST: POST /posts (Form submission)
     * FLOW: Route → Controller (HERE) → Model → Database
     */
    public function store(Request $request)
    {
        // CONTROLLER VALIDATES INPUT
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'author' => 'required|string|max:100',
        ]);

        // CONTROLLER CALLS MODEL TO SAVE DATA
        // Model handles validation and database insertion
        $post = Post::create($validated);

        // CONTROLLER RETURNS REDIRECT RESPONSE
        return redirect()
            ->route('posts.show', $post->id)
            ->with('success', 'Post created successfully!');

        /* DATA FLOW:
         * 1. User submits form via POST /posts
         * 2. Router directs to PostController@store
         * 3. Controller validates input
         * 4. Controller calls Post::create() (Model)
         * 5. Model validates and inserts into database
         * 6. Model returns created Post object
         * 7. Controller redirects to show page
         */
    }

    /**
     * 🔵 STEP 4: Display a specific post (SHOW action)
     *
     * REQUEST: GET /posts/{id}
     * FLOW: Route → Controller (HERE) → Model → View
     */
    public function show(Post $post)
    {
        // Route Model Binding automatically calls Post::find($id)
        // $post is automatically injected by Laravel

        // CONTROLLER PASSES DATA TO VIEW
        return view('posts.show', ['post' => $post]);

        /* DATA FLOW:
         * 1. User visits GET /posts/5
         * 2. Router matches to PostController@show
         * 3. Laravel's Route Model Binding calls Post::find(5)
         * 4. Model returns Post object
         * 5. $post injected into show() method
         * 6. Controller passes to view: view('posts.show', ['post' => $post])
         * 7. View renders post details in HTML
         */
    }

    /**
     * 🟠 STEP 5: Show form for editing a post (EDIT action)
     *
     * REQUEST: GET /posts/{id}/edit
     * FLOW: Route → Controller (HERE) → Model → View
     */
    public function edit(Post $post)
    {
        // Route Model Binding provides the $post object

        // CONTROLLER PASSES DATA TO VIEW
        return view('posts.edit', ['post' => $post]);
    }

    /**
     * 🟣 STEP 6: Update post in database (UPDATE action)
     *
     * REQUEST: PUT/PATCH /posts/{id}
     * FLOW: Route → Controller (HERE) → Model → Database
     */
    public function update(Request $request, Post $post)
    {
        // CONTROLLER VALIDATES NEW INPUT
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'author' => 'required|string|max:100',
        ]);

        // CONTROLLER CALLS MODEL TO UPDATE DATA
        $post->update($validated);

        // CONTROLLER RETURNS REDIRECT RESPONSE
        return redirect()
            ->route('posts.show', $post->id)
            ->with('success', 'Post updated successfully!');
    }

    /**
     * ⚫ STEP 7: Delete a post (DESTROY action)
     *
     * REQUEST: DELETE /posts/{id}
     * FLOW: Route → Controller (HERE) → Model → Database
     */
    public function destroy(Post $post)
    {
        // CONTROLLER CALLS MODEL TO DELETE
        $post->delete();

        // CONTROLLER RETURNS REDIRECT RESPONSE
        return redirect()
            ->route('posts.index')
            ->with('success', 'Post deleted successfully!');
    }
}
