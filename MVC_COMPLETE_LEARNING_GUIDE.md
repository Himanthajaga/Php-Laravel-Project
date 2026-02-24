# Laravel MVC Architecture - Day 2 Complete Learning Resource

## 📊 Quick Visual Summary

```
┌──────────────────────────────────────────────────────────────────┐
│                    REQUEST JOURNEY IN MVC                         │
└──────────────────────────────────────────────────────────────────┘

USER'S BROWSER
      │
      │ Types URL or clicks link
      │ Example: /posts or POST /posts
      │
      ▼
┌──────────────────────────────────────────────────────────────────┐
│ 1️⃣  ROUTE (routes/web.php)                                       │
│ ────────────────────────────                                     │
│ Matches URL pattern and decides which controller to call          │
│                                                                   │
│ Example:                                                          │
│ Route::resource('posts', PostController::class);                 │
│ → Automatically creates 7 RESTful routes                          │
└────────────────────┬─────────────────────────────────────────────┘
                     │
                     ▼
┌──────────────────────────────────────────────────────────────────┐
│ 2️⃣  CONTROLLER (app/Http/Controllers/PostController.php)        │
│ ──────────────────────────────────────────────────────────       │
│ Orchestrator - handles logic and coordinates communication       │
│                                                                   │
│ public function index() {                                        │
│     $posts = Post::all();  ← Calls Model                         │
│     return view('posts.index', ['posts' => $posts]);             │
│ }                                                                 │
└────────────────────┬─────────────────────────────────────────────┘
                     │
      ┌──────────────┴──────────────┐
      │                             │
      ▼                             ▼
┌──────────────┐         ┌──────────────────────┐
│ 3️⃣  MODEL    │         │ 4️⃣  VIEW            │
│              │         │                      │
│ Post::all()  │         │ posts/index.blade.php│
│ Queries DB   │         │ Renders HTML         │
│ Returns data │         │ Loops through $posts │
└──────┬───────┘         └──────┬───────────────┘
       │                        │
       │ Database query         │ HTML template
       │                        │
       ▼                        ▼
┌──────────────┐         ┌──────────────────────┐
│ DATABASE     │         │ HTML OUTPUT          │
│ SELECT * ... │         │ <ul>                 │
└──────────────┘         │   <li>Post 1</li>   │
                         │   <li>Post 2</li>   │
                         │ </ul>               │
                         └──────┬───────────────┘
                                │
                                ▼
                         ┌──────────────────────┐
                         │ BROWSER RECEIVES     │
                         │ AND DISPLAYS HTML    │
                         │ TO USER              │
                         └──────────────────────┘
```

---

## 🎯 The 7 RESTful Actions Explained

When you use `Route::resource('posts', PostController::class);`, Laravel automatically creates:

### **1️⃣ INDEX - List All Resources**
```
REQUEST:  GET /posts
ROUTE:    routes/web.php
CONTROLLER: PostController@index()
MODEL:    Post::all()
VIEW:     resources/views/posts/index.blade.php

FLOW: Show all posts in a table or list
```


Good luck with your Laravel learning journey! 🚀

---

8. **Style the views** - Improve UI with Tailwind CSS
7. **Add validation** - Enhance form validation
6. **Add relationships** - Create User-Post relationship
5. **Understand the flow** - Trace through each action
4. **Modify posts** - Use the edit functionality
3. **Create sample posts** - Use the create form
2. **Test the routes** - Visit `/posts` in your browser
1. **Explore the code** - Open each file and read the comments

## 🔗 Next Steps

---

✅ Complete request-response cycle  
✅ How models interact with databases  
✅ How to pass data from controllers to views  
✅ How to validate user input in controllers  
✅ Route Model Binding for automatic dependency injection  
✅ How to create models, controllers, and views  
✅ The 7 RESTful actions (INDEX, CREATE, STORE, SHOW, EDIT, UPDATE, DESTROY)  
✅ How data flows from Route → Controller → Model → View  
✅ What MVC architecture is and why it's important  

## 🎯 What You've Learned

---

| **Database** | `database/database.sqlite` | Store data | Tables, records |
| **View** | `resources/views/posts/*.blade.php` | Render HTML | `{{ $post->title }}`, `@foreach` |
| **Model** | `app/Models/Post.php` | Define data & queries | `Post::all()`, `Post::find(5)` |
| **Controller** | `app/Http/Controllers/PostController.php` | Handle requests & coordinate | `public function index()` |
| **Route** | `routes/web.php` | Map URLs to controllers | `Route::resource('posts', ...)` |
|-------|----------|---------|---------|
| Layer | Location | Purpose | Example |

## 📚 Summary Table

---

```
http://localhost:8000/posts
# Visit in browser

>>> Post::create(['title' => 'Test', 'content' => 'Test content', 'author' => 'John'])
php artisan tinker
# Create a test post

php artisan migrate
# Run migrations (if not already done)

php artisan serve
# Start Laravel development server
```bash

Run these commands:

## ✅ Testing Your Implementation

---

9. **Migration file** - Database schema for posts table
8. **posts/edit.blade.php** - Edit post form view
7. **posts/create.blade.php** - Create post form view
6. **posts/show.blade.php** - Show single post view
5. **posts/index.blade.php** - List all posts view
4. **routes/web.php** - Updated with routes and documentation
3. **Post.php** (Model) - Data model with documentation
2. **PostController.php** - All 7 RESTful actions with comments
1. **MVC_ARCHITECTURE_GUIDE.md** - Comprehensive documentation

### **Files Created Today:**

## 🚀 Your Project Files

---

```
DELETE      | /posts/{id}     | DESTROY  | Delete one
PUT         | /posts/{id}     | UPDATE   | Modify one
GET         | /posts/{id}/edit| EDIT     | Show form
GET         | /posts/{id}     | SHOW     | View one
POST        | /posts          | STORE    | Create one
GET         | /posts/create   | CREATE   | Show form
GET         | /posts          | INDEX    | List all
─────────────────────────────────────────────────────
HTTP METHOD | URL             | ACTION   | PURPOSE
```

**Routes**: Standard operations on resources
**Resource**: posts, users, comments, etc.

REST = Representational State Transfer

## 🎓 RESTful API Standard

---

```
});
    // $post is automatically loaded!
Route::get('/posts/{post}', function(Post $post) {
// You can do:

});
    $post = Post::find($id);
Route::get('/posts/{id}', function($id) {
// Instead of:
```php
### **Route Model Binding**

- **DELETE**: Remove data
- **PUT/PATCH**: Update existing data
- **POST**: Create new data
- **GET**: Retrieve data (safe, no side effects)
### **HTTP Methods & Actions**

```
        Validate  Data
 URL    Request   Return    for View   HTML
 Map    Process   Query DB  Prepare   Render
  ↓         ↓         ↓        ↓         ↓
Route → Controller → Model → Controller → View → Browser
```
### **One-Way Data Flow**

- **Route**: Only handles URL mapping (which controller to call)
- **View**: Only handles presentation (how to display data)
- **Controller**: Only handles logic (what to do with data)
- **Model**: Only handles data (database, validation)
### **Separation of Concerns**

## 💡 Key Concepts to Remember

---

```
        User sees updated post
        Browser navigates to: GET /posts/5
Step 12: Controller redirects to show

        Returns success
Step 11: Database confirms update

        WHERE id = 5
        SET title = 'Updated Title', updated_at = NOW()
        UPDATE posts
Step 10: Model updates Database

        $post->update($validated)
Step 9: Controller validates and calls Model

        }
            return redirect()->route('posts.show', $post->id);
            $post->update($validated);
            $validated = $request->validate([...]);
Step 8: public function update(Request $request, Post $post) {

        Laravel's Route Model Binding provides $post
Step 7: Router matches to PostController@update

        With data: {title: "Updated Title", ...}
        PUT /posts/5 (or PATCH)
Step 6: Form submits

        Changes title to: "Updated Title"
Step 5: User modifies content

        Content textarea shows: current content
        Author input shows: current author
        Title input shows: current title
Step 4: View displays form filled with current data

        }
            return view('posts.edit', ['post' => $post]);
Step 3: public function edit(Post $post) {

        - Passes $post parameter
        - Calls Post::find(5)
        - Extracts id: 5
        Laravel's Route Model Binding automatically:
Step 2: Router matches to PostController@edit

        Browser navigates to: GET /posts/5/edit
Step 1: User clicks "Edit" on post #5
```
### **Example 3: Editing a Post**

```
        User sees the newly created post
Step 12: Same flow as "Show One Post"

        Browser navigates to: GET /posts/3
        redirect()->route('posts.show', 3)
Step 11: Controller redirects

        Post object with id: 3
Step 10: Model returns created Post

        Database assigns id: 3
        VALUES ('MVC...', 'Bob', '...')
        INSERT INTO posts (title, author, content)
Step 9: Model saves to Database

        Model receives: {title: "MVC...", author: "Bob", content: "..."}
        Post::create($validated)
Step 8: Controller calls Model

        If invalid: redirect back with errors
        If valid: continue
        Checks: is title required? is content required?
Step 7: Controller validates data

        }
            return redirect()->route('posts.show', $post->id);
            $post = Post::create($validated);
            $validated = $request->validate([...]);
        public function store(Request $request) {
Step 6: Router matches to PostController@store

        With data: {title, author, content}
        POST /posts
Step 5: Form submits

        User clicks Submit button
        Content: "MVC stands for..."
        Author: "Bob"
        Title: "MVC Architecture"
Step 4: User fills form with:

        Shows: Title input, Author input, Content textarea
        resources/views/posts/create.blade.php
Step 3: View displays empty form

        }
            return view('posts.create');
        public function create() {
Step 2: Router matches to PostController@create

        Browser navigates to: GET /posts/create
Step 1: User clicks "Create New Post" button
```
### **Example 2: Creating a New Post**

```
        Displays rendered page to user
Step 10: Browser receives HTML

        </div>
            <p>...</p>
            <h2>PHP OOP</h2>
        <div>
        </div>
            <p>...</p>
            <h2>Laravel Tips</h2>
        <div>
Step 9: HTML is generated

        @endforeach
            </div>
                <p>{{ $post->content }}</p>
                <h2>{{ $post->title }}</h2>
            <div>
        @foreach($posts as $post)
Step 8: View renders HTML

        View receives $posts variable
        view('posts.index', ['posts' => $posts])
Step 7: Controller passes data to View

        ]
            Post {id: 2, title: "PHP OOP", content: "...", author: "Jane"}
            Post {id: 1, title: "Laravel Tips", content: "...", author: "John"},
        [
        Database returns array of Post objects:
Step 6: Model queries Database

        SELECT * FROM posts;
        Post::all() executes:
Step 5: Controller calls Model

        }
            return view('posts.index', ['posts' => $posts]);
            $posts = Post::all();
        public function index() {
Step 4: PostController@index is called

        Matches: GET /posts → PostController@index
        Routes sees: Route::resource('posts', PostController::class)
Step 3: Laravel Router matches the request

        GET /posts
Step 2: Browser sends HTTP request

        Enters: http://localhost:8000/posts
Step 1: User visits browser address bar
```
### **Example 1: Viewing All Posts**

## 🔄 Complete Data Flow Examples

---

```
        └── edit.blade.php    ← 4️⃣ VIEW (Edit form)
        ├── create.blade.php  ← 4️⃣ VIEW (Create form)
        ├── show.blade.php    ← 4️⃣ VIEW (Show one)
        ├── index.blade.php   ← 4️⃣ VIEW (List all)
    └── posts/
└── 🔴 resources/views/
│
│   └── 2026_02_24_050405_create_posts_table.php  ← Database schema
├── 🟣 database/migrations/
│
│   └── Post.php             ← 3️⃣ MODEL (Data operations)
│   ├── User.php
├── 🟡 app/Models/
│
│   └── PostController.php   ← 2️⃣ CONTROLLER (Business logic)
│   ├── Controller.php       (Base class)
├── 🟢 app/Http/Controllers/
│
│   └── web.php              ← 1️⃣ ROUTES (URL → Controller mapping)
├── 🔵 routes/
│
C:\Users\UsEr\Herd\example\
```

Your project follows this structure:

## 📂 File Structure Overview

---

```
FLOW: User clicks delete → Controller removes from database

DATABASE: DELETE record
MODEL:    $post->delete()
CONTROLLER: PostController@destroy(Post $post)
ROUTE:    routes/web.php (Route Model Binding)
REQUEST:  DELETE /posts/5
```
### **7️⃣ DESTROY - Delete Resource**

```
FLOW: User modifies form → Controller validates → Model saves changes

DATABASE: UPDATE existing record
MODEL:    $post->update($validated)
CONTROLLER: PostController@update(Request $request, Post $post)
ROUTE:    routes/web.php (Route Model Binding)
REQUEST:  PUT /posts/5
```
### **6️⃣ UPDATE - Save Changes to Resource**

```
FLOW: Load post data and display in edit form

VIEW:     resources/views/posts/edit.blade.php
MODEL:    Post::find(5) [automatic via binding]
CONTROLLER: PostController@edit(Post $post)
ROUTE:    routes/web.php (Route Model Binding)
REQUEST:  GET /posts/5/edit
```
### **5️⃣ EDIT - Show Form for Editing Resource**

```
FLOW: Display single post with full details

VIEW:     resources/views/posts/show.blade.php
MODEL:    Post::find(5) [automatic via binding]
CONTROLLER: PostController@show(Post $post)
ROUTE:    routes/web.php (Route Model Binding)
REQUEST:  GET /posts/5
```
### **4️⃣ SHOW - Display One Resource**

```
FLOW: User submits create form → Controller validates → Model saves

DATABASE: INSERT new record
MODEL:    Post::create($validated)
CONTROLLER: PostController@store(Request $request)
ROUTE:    routes/web.php
REQUEST:  POST /posts
```
### **3️⃣ STORE - Save New Resource**

```
FLOW: Display blank form for creating new post

VIEW:     resources/views/posts/create.blade.php
MODEL:    (No model call)
CONTROLLER: PostController@create()
ROUTE:    routes/web.php
REQUEST:  GET /posts/create
```
### **2️⃣ CREATE - Show Form for New Resource**
