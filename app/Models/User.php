<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Laratrust\Contracts\LaratrustUser;
use Laratrust\Traits\HasRolesAndPermissions;

class User extends Authenticatable implements LaratrustUser
{
    use HasRolesAndPermissions, HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'confirmation_code',
        'confirmed',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            $originalUsername = strtolower(str_replace(' ', '', $user->name));

            // Remove special characters from the username
            $username = preg_replace('/[^a-zA-Z0-9]/', '', $originalUsername);

            $count = 1;

            // Check if the username already exists
            while (static::where('username', $username)->exists()) {
                $username = $originalUsername . $count;
                $count++;
            }

            $user->username = $username;
        });
    }

    /* Set the user's password, automatically bcrypt it.
    *
    * @param  string  $password
    * @return void
    */
    // public function setPasswordAttribute($password)
    // {
    //     $this->attributes['password'] = Hash::make($password);
    // }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function notifications()
    {
        return $this->morphMany(Notification::class, 'notifiable');
    }

    public function notificationPreferences()
    {
        return $this->hasOne(NotificationPreference::class);
    }

    public function isFollowing(User $user)
    {
        return $this->followedUsers->contains($user);
    }

    public function followedUsers()
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'followed_id');
    }

    public function followingCount()
    {
        return $this->hasMany(Follow::class, 'follower_id')->count();
    }

    public function followersCount()
    {
        return $this->hasMany(Follow::class, 'followed_id')->count();
    }

    public function instruments()
    {
        return $this->belongsToMany(Instrument::class);
    }

    public function hiddenPosts()
    {
        return $this->belongsToMany(Post::class, 'user_hidden_posts', 'user_id', 'post_id')
            ->withTimestamps()
            ->withPivot('hidden');
    }

    public function postReports()
    {
        return $this->hasMany(PostReport::class);
    }
}
