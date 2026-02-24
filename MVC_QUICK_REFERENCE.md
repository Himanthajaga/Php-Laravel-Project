# 🚀 MVC Quick Reference Card - Cheat Sheet

## The 4 Layers of MVC

```
REQUEST
  ↓
ROUTE → Identifies which controller method to call
  ↓
CONTROLLER → Handles request, calls Model, passes to View
  ↓
MODEL ↔ DATABASE → Queries data, validates, returns to Controller
  ↓
VIEW → Receives data, renders HTML
  ↓
RESPONSE (HTML sent to browser)
```

---

## 7 RESTful Actions Cheat Sheet

```
┌─────────┬────────┬──────────────┬──────────────┬─────────────────┐
│ Action  │ Method │ URL          │ Controller   │ Purpose         │
├─────────┼────────┼──────────────┼──────────────┼─────────────────┤
│ INDEX   │ GET    │ /posts       │ index()      │ List all        │
│ CREATE  │ GET    │ /posts/create│ create()     │ Show form       │
│ STORE   │ POST   │ /posts       │ store()      │ Save new        │
│ SHOW    │ GET    │ /posts/5     │ show()       │ Show one        │
│ EDIT    │ GET    │ /posts/5/edit│ edit()       │ Show edit form  │
│ UPDATE  │ PUT    │ /posts/5     │ update()     │ Save changes    │
│ DESTROY │ DELETE │ /posts/5     │ destroy()    │ Delete          │
└─────────┴────────┴──────────────┴──────────────┴─────────────────┘
```

---

## Code Templates

### Route Resource
```php
// routes/web.php
Route::resource('posts', PostController::class);
// Creates all 7 routes automatically
```

### Controller Index
```php
public function index()
{
    $posts = Post::all();
    return view('posts.index', ['posts' => $posts]);
}
```

### Controller Show
```php
public function show(Post $post)
{
    return view('posts.show', ['post' => $post]);
}
```

### Controller Store
```php
public function store(Request $request)
{
    $validated = $request->validate([...]);
    $post = Post::create($validated);
    return redirect()->route('posts.show', $post->id);
}
```

### Model
```php
class Post extends Model
{
    protected $fillable = ['title', 'content', 'author'];
}
```

### View Loop
```blade
@foreach($posts as $post)
    <h2>{{ $post->title }}</h2>
    <p>{{ $post->content }}</p>
@endforeach
```

### View Link
```blade
<a href="{{ route('posts.show', $post->id) }}">View</a>
<a href="{{ route('posts.edit', $post->id) }}">Edit</a>
```

### View Form
```blade
<form action="{{ route('posts.store') }}" method="POST">
    @csrf
    <input type="text" name="title">
    <button type="submit">Create</button>
</form>
```

---

## Common Laravel Model Methods

```php
Post::all()                          // All posts
Post::find(5)                        // Find by id
Post::where('author', 'John')->get() // Filter
Post::create([...])                  // Create new
$post->update([...])                 // Update
$post->delete()                      // Delete
```

---

## Common Blade Directives

```blade
{{ $variable }}           <!-- Echo variable -->
@if(@condition)          <!-- If statement -->
@foreach($array as $item) <!-- Loop -->
@csrf                     <!-- CSRF token -->
@method('PUT')            <!-- HTTP method override -->
@error('field')           <!-- Show error -->
{{ route('name', $id) }}  <!-- Generate URL -->
```

---

## HTTP Methods

```
GET     → Retrieve (safe, no changes)
POST    → Create (creates new record)
PUT     → Update (replaces entire record)
PATCH   → Update (partial changes)
DELETE  → Delete (removes record)
```

---

## File Locations

```
Routes          → routes/web.php
Controller      → app/Http/Controllers/PostController.php
Model           → app/Models/Post.php
Migration       → database/migrations/[timestamp]_create_posts_table.php
Views           → resources/views/posts/[action].blade.php
Database        → database/database.sqlite
```

---

## Data Flow for POST Request (Create)

```
1. User fills form on posts/create.blade.php
2. Form submits to POST /posts
3. Route matches to PostController@store()
4. Controller validates with $request->validate()
5. Controller calls Post::create($validated)
6. Model inserts into database
7. Database returns new Post object
8. Controller redirects to posts.show
9. User sees new post
```

---

## Common Patterns

### Pass Multiple Variables to View
```php
return view('posts.show', [
    'post' => $post,
    'author' => $post->author,
    'comments' => $post->comments
]);
```

### Generate URL
```blade
<a href="{{ route('posts.show', $post->id) }}">View</a>
<!-- Generates: /posts/5 -->
```

### Form with CSRF & Method
```blade
<form action="{{ route('posts.update', $post->id) }}" method="POST">
    @csrf
    @method('PUT')
    ...
</form>
```

### Conditional Rendering
```blade
@if($posts->isEmpty())
    <p>No posts found</p>
@else
    @foreach($posts as $post)
        ...
    @endforeach
@endif
```

---

## Debugging Tips

### Use dd() to dump and die
```php
dd($posts); // Stops execution, displays $posts
```

### Use tinker to query database
```bash
php artisan tinker
>>> Post::all()
>>> Post::create([...])
```

### Check routes
```bash
php artisan route:list
```

### Check migrations status
```bash
php artisan migrate:status
```

---

## Validation Examples

```php
$validated = $request->validate([
    'title' => 'required|string|max:255',
    'content' => 'required|string',
    'email' => 'required|email|unique:users',
    'age' => 'required|integer|between:18,65'
]);
```

---

## Request-Response Summary

```
REQUEST COMES IN
↓
Route::resource('posts', PostController::class) matches URL
↓
PostController method executes
↓
- Gets request data ($request->all())
- Validates data ($request->validate())
- Calls Model (Post::create(), Post::find(), etc.)
- Model queries database
- Returns result to Controller
↓
Controller decides response:
- return view(...) → Render Blade template
- return redirect() → Redirect to another URL
- return response(...) → Custom response
↓
RESPONSE SENT TO BROWSER
```

---

## Quick Problem Solving

**Problem: Page shows "No posts"**
- Check: Are there posts in database?
- Use: `php artisan tinker` → `Post::all()`
- Fix: Create posts using create form or tinker

**Problem: Form won't submit**
- Check: Is form action URL correct? (`route('posts.store')`)
- Check: Is @csrf token present?
- Check: Is method POST? (`method="POST"`)

**Problem: 404 error**
- Check: Does route exist? (`php artisan route:list`)
- Check: Is URL spelled correctly?
- Check: Is resource route defined? (`Route::resource()`)

**Problem: Missing variable in view**
- Check: Did controller pass the variable?
- Check: Did controller use correct key name? (`['posts' => $posts]`)
- Check: Did view reference correct variable? (`{{ $posts }}`)

**Problem: Database error**
- Check: Did you run migrations? (`php artisan migrate`)
- Check: Does table exist in database?
- Check: Does Model match table name?

---

## Performance Tips

- Use `select()` to only get needed columns
- Use eager loading to avoid N+1 queries
- Cache frequently accessed data
- Index database columns
- Paginate large result sets

```php
// Avoid N+1 query problem
Post::with('author')->get() // Instead of querying author for each post
```

---

## Security Reminders

✅ Always validate input: `$request->validate()`
✅ Always use @csrf in forms
✅ Use mass assignment protection: `$fillable`
✅ Use route model binding for authorization
✅ Sanitize output: `{{ }}` auto-escapes HTML
✅ Use middleware for authentication

---

**Print this card and keep it handy while coding!** 📋

