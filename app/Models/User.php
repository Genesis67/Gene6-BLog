<?php
namespace App\Models;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function posts(): HasMany {
        return $this->hasMany(Post::class);
    }

    public function likedPosts(){
        return $this->belongsToMany(Post::class, 'likes', 'user_id', 'post_id');
    }
//this function allows u to find all users a specific user is following,
 
    public function following(): BelongsToMany{
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id');
    }
//The following relationship defines an inverse relationship to find all the users who are following them
    public function followers(): BelongsToMany{
        return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id');
    }
    //Helper method: check if the current user is following another user.
    public function isFollowing(User $user): bool {
        return $this->following->contains($user->id);
    }
}
