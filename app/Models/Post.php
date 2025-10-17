<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Post extends Model
{
    //
    use HasFactory;
      protected $fillable = [
        'title',
        'content',
        'user_id',
    ];
    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
    
    // this method allows you to get all the comments for a post or product by simply calling $post->comments 
    public function comments(): MorphMany{
        return $this->MorphMany(Comment::class, 'commentable');
    }

    public function likes(){
        return $this->belongsToMany(User::class, 'likes', 'post_id', 'user_id');
    }
}
