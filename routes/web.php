<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

/**
 * ROUTE LAYER - URL Mapping
 *
 * Routes define:
 * ✓ What URLs are available
 * ✓ Which Controller method handles each URL
 * ✓ The HTTP method (GET, POST, PUT, DELETE, etc.)
 * ✓ Route parameters (like {id})
 *
 * In MVC: ROUTE directs user requests to appropriate CONTROLLER
 */

// Original routes
Route::get('/', function () {
    return view('home');
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/contact', function () {
    return view('contact');
});

/**
 * 📚 POSTS RESOURCE ROUTES - MVC EXAMPLE
 *
 * Route::resource() automatically creates 7 RESTful routes:
 *
 * HTTP METHOD | URL            | CONTROLLER ACTION | PURPOSE
 * ─────────────────────────────────────────────────────────────
 * GET         | /posts         | index()           | List all posts
 * GET         | /posts/create  | create()          | Show create form
 * POST        | /posts         | store()           | Save new post
 * GET         | /posts/{id}    | show($id)         | Show one post
 * GET         | /posts/{id}/edit| edit($id)        | Show edit form
 * PUT/PATCH   | /posts/{id}    | update($id)       | Update post
 * DELETE      | /posts/{id}    | destroy($id)      | Delete post
 */
Route::resource('posts', PostController::class);

/**
 * 🔄 DATA FLOW FOR EACH ROUTE:
 *
 * 1. GET /posts (View all posts)
 *    Route → PostController@index → Post::all() → posts.index view
 *
 * 2. GET /posts/create (Show create form)
 *    Route → PostController@create → posts.create view
 *
 * 3. POST /posts (Create new post)
 *    Route → PostController@store → Post::create() → redirect
 *
 * 4. GET /posts/5 (View single post)
 *    Route → PostController@show → Post::find(5) → posts.show view
 *
 * 5. GET /posts/5/edit (Show edit form)
 *    Route → PostController@edit → posts.edit view
 *
 * 6. PUT /posts/5 (Update post)
 *    Route → PostController@update → $post->update() → redirect
 *
 * 7. DELETE /posts/5 (Delete post)
 *    Route → PostController@destroy → $post->delete() → redirect
 */


