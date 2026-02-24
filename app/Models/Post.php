<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * MODEL LAYER - Data & Business Logic
 *
 * The Model represents a table in the database and handles:
 * ✓ Table structure definition
 * ✓ Data validation
 * ✓ Database queries
 * ✓ Relationships with other models
 * ✓ Business logic related to data
 *
 * In MVC: CONTROLLER calls MODEL to get/save data
 */
class Post extends Model
{
    /**
     * Define which attributes can be mass-assigned
     * This is a security feature to prevent unwanted fields from being saved
     */
    protected $fillable = [
        'title',
        'content',
        'author',
    ];

    /**
     * 🔍 HOW MODELS WORK:
     *
     * 1. QUERY DATABASE:
     *    Post::all() → Returns all posts as collection
     *    Post::find(5) → Returns single post with id=5
     *    Post::where('author', 'John')->get() → Returns posts by author
     *
     * 2. CREATE/INSERT:
     *    Post::create(['title' => '...', 'content' => '...', 'author' => '...'])
     *
     * 3. UPDATE/MODIFY:
     *    $post->update(['title' => 'New Title'])
     *
     * 4. DELETE/REMOVE:
     *    $post->delete()
     *
     * 5. RELATIONSHIPS (if needed):
     *    public function author() {
     *        return $this->belongsTo(User::class);
     *    }
     */
}


