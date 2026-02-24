# Laravel MVC Architecture - Visual Diagrams

## 🎨 ASCII Diagrams for Understanding Data Flow

### Diagram 1: Complete Request-Response Cycle

```
╔════════════════════════════════════════════════════════════════════════════╗
║                          REQUEST-RESPONSE CYCLE                            ║
╚════════════════════════════════════════════════════════════════════════════╝

                              USER'S BROWSER
                                    │
                    User clicks link or enters URL
                         GET /posts (example)
                                    │
                                    ▼
                    ┌───────────────────────────┐
                    │   HTTP REQUEST SENT       │
                    └────────────┬──────────────┘
                                 │
                                 ▼
        ╔════════════════════════════════════════════════╗
        ║            LARAVEL APPLICATION                ║
        ║                                                ║
        ║  ┌──────────────────────────────────────┐     ║
        ║  │  1️⃣  ROUTING LAYER                  │     ║
        ║  │  routes/web.php                     │     ║
        ║  │  Matches: /posts → PostController  │     ║
        ║  │  Method: GET                        │     ║
        ║  └────────────┬─────────────────────────┘    ║
        ║               │                               ║
        ║               ▼                               ║
        ║  ┌──────────────────────────────────────┐     ║
        ║  │  2️⃣  CONTROLLER LAYER               │     ║
        ║  │  PostController.php                 │     ║
        ║  │  Action: index()                    │     ║
        ║  │  Calls: Post::all()                 │     ║
        ║  └────────────┬─────────────────────────┘    ║
        ║               │                               ║
        ║               ├─────────────────┐             ║
        ║               │                 │             ║
        ║               ▼                 ▼             ║
        ║  ┌──────────────────┐  ┌─────────────────┐   ║
        ║  │ 3️⃣ MODEL LAYER  │  │ 4️⃣ VIEW LAYER  │   ║
        ║  │ Post.php         │  │ index.blade.php │   ║
        ║  │ Queries DB       │  │ Renders HTML    │   ║
        ║  └────────┬─────────┘  └────────┬────────┘   ║
        ║           │                     │             ║
        ║           ▼                     │             ║
        ║  ┌──────────────────┐          │             ║
        ║  │  DATABASE        │          │             ║
        ║  │  Returns data    │          │             ║
        ║  └────────┬─────────┘          │             ║
        ║           │                     │             ║
        ║           └─────────┬───────────┘             ║
        ║                     ▼                         ║
        ║           ┌──────────────────┐               ║
        ║           │ HTML OUTPUT      │               ║
        ║           │ Generated        │               ║
        ║           └────────┬─────────┘               ║
        ║                    │                         ║
        ╚════════════════════╪═════════════════════════╝
                             │
                             ▼
                    ┌──────────────────────┐
                    │  HTTP RESPONSE       │
                    │  (HTML Content)      │
                    └──────────┬───────────┘
                               │
                               ▼
                       BROWSER RECEIVES
                       AND DISPLAYS PAGE
```

---

### Diagram 2: Model-View-Controller Communication

```
╔════════════════════════════════════════════════════════════════════╗
║              MVC LAYERS & COMMUNICATION FLOW                       ║
╚════════════════════════════════════════════════════════════════════╝

    ┌─────────────────────────┐
    │   REQUEST FROM BROWSER  │
    │   GET /posts            │
    └────────────┬────────────┘
                 │
                 ▼
    ╔══════════════════════════════════════════════════╗
    ║  ROUTE LAYER                                     ║
    ║  ─────────────────────────────────────────────   ║
    ║  File: routes/web.php                           ║
    ║  Code: Route::resource('posts', ...)            ║
    ║  Purpose: Map URL to Controller method          ║
    ║  Finds: /posts → PostController@index()         ║
    ╚══════════════┬═══════════════════════════════════╝
                   │
                   ▼
    ╔══════════════════════════════════════════════════╗
    ║  CONTROLLER LAYER                                ║
    ║  ─────────────────────────────────────────────   ║
    ║  File: app/Http/Controllers/PostController.php   ║
    ║  Method: public function index()                 ║
    ║  Responsibilities:                               ║
    ║  • Receive HTTP request                          ║
    ║  • Validate input (if needed)                    ║
    ║  • Call Model to get/save data                   ║
    ║  • Pass data to View                             ║
    ║  • Return response                               ║
    ║                                                  ║
    ║  Example Code:                                   ║
    ║  $posts = Post::all();  ← Calls Model           ║
    ║  return view(...);      ← Returns View          ║
    ╚══════════════╦═══════════════════════════════════╝
                   │
           ┌───────┴──────┐
           │              │
           ▼              ▼
    ╔═════════════════┐ ╔═════════════════════════╗
    ║ MODEL LAYER     │ ║ VIEW LAYER              ║
    ║ ──────────────  │ ║ ─────────────────────── ║
    ║ File: Post.php  │ ║ File: posts/index.bp   ║
    ║                 │ ║                         ║
    ║ Responsibilities│ ║ Responsibilities:       ║
    ║ • Define table  │ ║ • Display data (HTML)   ║
    ║ • Validate data │ ║ • Format output         ║
    ║ • Query DB      │ ║ • User interface        ║
    ║ • Return data   │ ║ • Receive variables     ║
    ║                 │ ║                         ║
    ║ Database Ops:   │ ║ Template Code:          ║
    ║ Post::all()     │ ║ @foreach($posts as ...) ║
    ║ → SELECT ALL    │ ║ {{ $post->title }}      ║
    ║                 │ ║ @endforeach             ║
    ╚════────┬────────┘ ╚────────┬────────────────╝
             │                   │
             └────────┬──────────┘
                      │
                      ▼
        ┌──────────────────────────────┐
        │ RESPONSE SENT TO BROWSER     │
        │ (HTML Page)                  │
        └──────────────────────────────┘
```

---

### Diagram 3: The 7 RESTful Routes

```
╔════════════════════════════════════════════════════════════════════════════╗
║                    7 RESTful Routes in Laravel                             ║
╚════════════════════════════════════════════════════════════════════════════╝

┌────────────────────────────────────────────────────────────────────────────┐
│ 1️⃣  INDEX - Display all resources                                          │
├────────────────────────────────────────────────────────────────────────────┤
│ METHOD:     GET                                                            │
│ URL:        /posts                                                         │
│ ACTION:     PostController@index()                                         │
│ PURPOSE:    Show list of all posts                                         │
│ RESPONSE:   View with array of posts                                       │
│ EXAMPLE:    <table>Posts List<table>                                       │
└────────────────────────────────────────────────────────────────────────────┘

┌────────────────────────────────────────────────────────────────────────────┐
│ 2️⃣  CREATE - Show form to create new resource                             │
├────────────────────────────────────────────────────────────────────────────┤
│ METHOD:     GET                                                            │
│ URL:        /posts/create                                                  │
│ ACTION:     PostController@create()                                        │
│ PURPOSE:    Display empty form for creating new post                       │
│ RESPONSE:   Blade template with <form>                                     │
│ EXAMPLE:    <form action="/posts" method="POST">...                        │
└────────────────────────────────────────────────────────────────────────────┘

┌────────────────────────────────────────────────────────────────────────────┐
│ 3️⃣  STORE - Save new resource to database                                 │
├────────────────────────────────────────────────────────────────────────────┤
│ METHOD:     POST                                                           │
│ URL:        /posts                                                         │
│ ACTION:     PostController@store()                                         │
│ PURPOSE:    Handle form submission, validate, and save data               │
│ RESPONSE:   Redirect to show page or index                                 │
│ EXAMPLE:    POST form → Validate → Post::create() → Redirect              │
└────────────────────────────────────────────────────────────────────────────┘

┌────────────────────────────────────────────────────────────────────────────┐
│ 4️⃣  SHOW - Display one resource                                           │
├────────────────────────────────────────────────────────────────────────────┤
│ METHOD:     GET                                                            │
│ URL:        /posts/{id}                                                    │
│ ACTION:     PostController@show(Post $post)                                │
│ PURPOSE:    Show details of single post (id = 5 → /posts/5)               │
│ RESPONSE:   View with one post object                                      │
│ EXAMPLE:    Display post title, content, author                            │
└────────────────────────────────────────────────────────────────────────────┘

┌────────────────────────────────────────────────────────────────────────────┐
│ 5️⃣  EDIT - Show form to edit existing resource                            │
├────────────────────────────────────────────────────────────────────────────┤
│ METHOD:     GET                                                            │
│ URL:        /posts/{id}/edit                                               │
│ ACTION:     PostController@edit(Post $post)                                │
│ PURPOSE:    Display form pre-filled with current post data                 │
│ RESPONSE:   Blade template with populated <form>                           │
│ EXAMPLE:    Form with values from database                                 │
└────────────────────────────────────────────────────────────────────────────┘

┌────────────────────────────────────────────────────────────────────────────┐
│ 6️⃣  UPDATE - Save changes to existing resource                            │
├────────────────────────────────────────────────────────────────────────────┤
│ METHOD:     PUT or PATCH                                                   │
│ URL:        /posts/{id}                                                    │
│ ACTION:     PostController@update(Post $post)                              │
│ PURPOSE:    Handle edit form submission, validate, and save changes        │
│ RESPONSE:   Redirect to show page or index                                 │
│ EXAMPLE:    PUT form → Validate → $post->update() → Redirect              │
└────────────────────────────────────────────────────────────────────────────┘

┌────────────────────────────────────────────────────────────────────────────┐
│ 7️⃣  DESTROY - Delete resource from database                               │
├────────────────────────────────────────────────────────────────────────────┤
│ METHOD:     DELETE                                                         │
│ URL:        /posts/{id}                                                    │
│ ACTION:     PostController@destroy(Post $post)                             │
│ PURPOSE:    Delete post from database                                      │
│ RESPONSE:   Redirect to index page                                         │
│ EXAMPLE:    DELETE → Confirm → $post->delete() → Redirect                 │
└────────────────────────────────────────────────────────────────────────────┘
```

---

### Diagram 4: Data Flow Through Each Layer

```
╔════════════════════════════════════════════════════════════════════════════╗
║                      DETAILED DATA FLOW EXAMPLE                            ║
║                    Creating a Post (Store Action)                          ║
╚════════════════════════════════════════════════════════════════════════════╝

USER'S PERSPECTIVE:
─────────────────────
User clicks "Create Post" → Fills form → Clicks Submit

TECHNICAL FLOW:
──────────────

┌─────────────────────────────────┐
│  1. FORM SUBMISSION             │
│  ─────────────────────────────  │
│  <form action="/posts"          │
│        method="POST">           │
│    <input name="title" ...>     │
│    <textarea name="content">    │
│  </form>                        │
│                                 │
│  Result: HTTP POST /posts       │
│  Payload: {title, content, ...} │
└────────────────┬────────────────┘
                 │
                 ▼
┌─────────────────────────────────┐
│  2. ROUTE MATCHING              │
│  ─────────────────────────────  │
│  Route::resource('posts', ...)  │
│  Matches: POST /posts           │
│  → PostController@store()       │
└────────────────┬────────────────┘
                 │
                 ▼
┌─────────────────────────────────┐
│  3. CONTROLLER (store method)   │
│  ─────────────────────────────  │
│  public function store(Request  │
│  $request) {                    │
│    // Step 1: Get form data     │
│    $data = $request->all();     │
│                                 │
│    // Step 2: Validate          │
│    $validated =                 │
│      $request->validate([...])  │
│                                 │
│    // Step 3: Call Model        │
│    $post = Post::create(        │
│      $validated                 │
│    );                           │
│                                 │
│    // Step 4: Redirect          │
│    return redirect(...)         │
│  }                              │
└────────────────┬────────────────┘
                 │
                 ├──────────────────────────┐
                 │ Form Data Flow           │
                 │                          │
                 ▼                          ▼
┌─────────────────────────────┐  ┌──────────────────────┐
│  4. VALIDATION              │  │  5. MODEL LAYER      │
│  ─────────────────────────  │  │  ──────────────────  │
│  Check constraints:         │  │  Post::create(...)   │
│  • title required?          │  │  • Validate again    │
│  • title max 255 chars?     │  │  • Assign fillable   │
│  • content required?        │  │  • Prepare for DB    │
│                             │  │  • Execute INSERT    │
│  If valid: continue         │  │                      │
│  If invalid: send back      │  └──────────┬───────────┘
│  with errors                │             │
│                             │             ▼
│                             │  ┌──────────────────────┐
│                             │  │  6. DATABASE         │
│                             │  │  ──────────────────  │
│                             │  │  INSERT INTO posts   │
│                             │  │  (title, content,    │
│                             │  │   author, timestamps)│
│                             │  │  VALUES (...)        │
│                             │  │                      │
│                             │  │  Database assigns:   │
│                             │  │  • id: 5 (auto)      │
│                             │  │  • created_at: now   │
│                             │  │  • updated_at: now   │
│                             │  │                      │
│                             │  │  Returns: success    │
│                             │  └──────────┬───────────┘
│                             │             │
└─────────────────────────────┘             │
                                            ▼
                            ┌──────────────────────────┐
                            │  7. MODEL RETURNS        │
                            │  Post object with id: 5  │
                            │  Back to Controller      │
                            └──────────┬───────────────┘
                                       │
                                       ▼
                            ┌──────────────────────────┐
                            │  8. CONTROLLER RESPONSE  │
                            │  ──────────────────────  │
                            │  redirect()->route(      │
                            │    'posts.show', 5)      │
                            └──────────┬───────────────┘
                                       │
                                       ▼
                            ┌──────────────────────────┐
                            │  9. HTTP REDIRECT        │
                            │  Location: /posts/5      │
                            │  HTTP 302 Response       │
                            └──────────┬───────────────┘
                                       │
                                       ▼
                            ┌──────────────────────────┐
                            │  10. BROWSER REDIRECTS   │
                            │  New request: GET /posts/5
                            │  (Now goes to show view) │
                            └──────────────────────────┘

USER SEES:
────────
✓ Post successfully created!
✓ Redirected to view the new post
✓ Displays: "MVC Architecture" with author and date
```

---

### Diagram 5: Controller - The Orchestrator

```
╔════════════════════════════════════════════════════════════════════════════╗
║           CONTROLLER: The Central Coordinator in MVC                       ║
╚════════════════════════════════════════════════════════════════════════════╝

                           HTTP REQUEST
                                │
                                ▼
                    ┌───────────────────────┐
                    │   Router identifies   │
                    │   which action to call│
                    └───────────┬───────────┘
                                │
                    ┌───────────▼─────────────┐
                    │  PostController::method │
                    └───────────┬─────────────┘
                                │
        ┌───────────────────────┼──────────────────────┐
        │                       │                      │
        ▼                       ▼                      ▼

    ╔═══════════╗        ╔═══════════╗        ╔═══════════╗
    ║ REQUEST   ║        ║ BUSINESS  ║        ║ RESPONSE  ║
    ║ HANDLER   ║        ║ LOGIC     ║        ║ BUILDER   ║
    ║ ─────────  ║        ║ ─────────  ║        ║ ─────────  ║
    ║           ║        ║           ║        ║           ║
    ║ • Get     ║        ║ • Validate║        ║ • Call    ║
    ║   input   ║        ║   data    ║        ║   View    ║
    ║           ║        ║           ║        ║           ║
    ║ • Extract ║        ║ • Process ║        ║ • Return  ║
    ║   params  ║        ║   data    ║        ║   JSON    ║
    ║           ║        ║           ║        ║           ║
    ║ • Check   ║        ║ • Call    ║        ║ • Redirect║
    ║   auth    ║        ║   Model   ║        ║           ║
    ║           ║        ║           ║        ║           ║
    ║ • Sanitize║        ║ • Access  ║        ║ • Send    ║
    ║   input   ║        ║   DB      ║        ║   headers ║
    ╚─────┬─────╝        ╚─────┬─────╝        ╚─────┬─────╝
          │                    │                    │
          └────────┬───────────┴──────────┬────────┘
                   │                      │
                   ▼                      ▼
            ┌────────────────┐     ┌──────────────┐
            │ MODEL LAYER    │     │ VIEW LAYER   │
            │ Get/Save data  │     │ Render HTML  │
            └────────────────┘     └──────────────┘

KEY RESPONSIBILITY:
───────────────────
The Controller is the TRAFFIC COP that:
1. Receives user requests
2. Coordinates with Models (data)
3. Coordinates with Views (presentation)
4. Maintains business logic
5. Returns appropriate responses
```

---

### Diagram 6: HTTP Methods & Request Cycle

```
╔════════════════════════════════════════════════════════════════════════════╗
║              HTTP METHODS IN Laravel RESTful Routes                        ║
╚════════════════════════════════════════════════════════════════════════════╝

BROWSER ACTION              HTTP METHOD    URL         CONTROLLER
─────────────────────────────────────────────────────────────────────────────

1. Visit /posts             GET            /posts      index()
   ↓ Browser navigation     Request Type   Response    Display list
   ↓                        (Safe, No)     Blade View  (No changes)
   ✓ Shows list

2. Click Create             GET            /posts/     create()
   ↓ Browser navigation     Request Type   create      Display form
   ↓                        (Safe, No)     Blade View  (No changes)
   ✓ Shows form

3. Submit form              POST           /posts      store()
   ↓ Form submission        Request Type   Response    Create data
   ↓                        (Unsafe)       Redirect    (Changes DB)
   ✓ Redirects to show

4. Click post title         GET            /posts/5    show()
   ↓ Browser navigation     Request Type   Response    Display detail
   ↓                        (Safe, No)     Blade View  (No changes)
   ✓ Shows detail

5. Click Edit               GET            /posts/5/   edit()
   ↓ Browser navigation     Request Type   edit        Display form
   ↓                        (Safe, No)     Blade View  (No changes)
   ✓ Shows edit form

6. Submit edited form       PUT/PATCH      /posts/5    update()
   ↓ Form submission        Request Type   Response    Update data
   ↓                        (Unsafe)       Redirect    (Changes DB)
   ✓ Redirects to show

7. Click Delete             DELETE         /posts/5    destroy()
   ↓ Form submission        Request Type   Response    Delete data
   ↓                        (Unsafe)       Redirect    (Changes DB)
   ✓ Redirects to index


HTTP METHOD MEANINGS:
─────────────────────

GET
├─ Safe: Yes (no side effects)
├─ Idempotent: Yes (can repeat safely)
├─ Cacheable: Yes
└─ Use for: Retrieving data

POST
├─ Safe: No (creates data)
├─ Idempotent: No (each call creates new)
├─ Cacheable: No (usually not)
└─ Use for: Creating new resources

PUT / PATCH
├─ Safe: No (modifies data)
├─ Idempotent: Yes (PUT is, PATCH may not)
├─ Cacheable: No
└─ Use for: Updating resources

DELETE
├─ Safe: No (removes data)
├─ Idempotent: Yes
├─ Cacheable: No
└─ Use for: Deleting resources

OPTIONS
├─ Safe: Yes
├─ Idempotent: Yes
└─ Use for: Getting available methods

HEAD
├─ Safe: Yes
├─ Idempotent: Yes
└─ Use for: GET without response body
```

---

## Summary

These diagrams show:
1. **Complete cycle** - From browser to response
2. **Layer communication** - How Model, View, Controller interact
3. **The 7 actions** - What each RESTful route does
4. **Data flow** - Step-by-step creation process
5. **Controller role** - How it orchestrates everything
6. **HTTP methods** - How different requests work

Use these diagrams to understand the flow when reading code!

