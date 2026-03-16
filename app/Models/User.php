<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Follow;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'surname',
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // $user->profile->bio

    public function profile(): HasOne
{
    return $this->hasOne(Profile::class);
}

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function followers(): BelongsToMany
{
    return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id');
}

public function following(): BelongsToMany
{
    return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id');
}

    public function isFollow($user)
{
    return Follow::where('following_id', $user->id)
        ->where('follower_id', $this->id)
        ->exists();
}

    public function getFullName(): string
    {
        return $this->name . " " . $this->surname;
    }
}
