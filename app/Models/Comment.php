<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Comment extends Model
{
    //incase we want to use seeding for fake testing
    use HasFactory;
    //mass asignment for securtiy purposes
    protected $fillable = ['body', 'user_id'];
    
//defines the polymorphic relationship
    public function commentable(): MorphTo {
        return $this->morphTo();
    }

 //   defines a simple inverse one to many relationship
    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
    

}
