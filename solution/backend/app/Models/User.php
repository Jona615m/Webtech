<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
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
     * Casting ensures data is in the correct format:
     * - 'datetime' converts timestamp to Carbon instance
     * - 'hashed' automatically hashes passwords when setting
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Automatically hashes password when User::create(['password' => 'plain'])
        ];
    }

    /**
     * MANY-TO-MANY RELATIONSHIP: Get the user's favorite comps
     * 
     * This creates a many-to-many relationship between Users and Comps
     * - A user can favorite many comps
     * - A comp can be favorited by many users
     * - Uses 'favorites' as the pivot table
     * 
     * Usage examples:
     * - Get all favorites: auth()->user()->favorites
     * - Add favorite: auth()->user()->favorites()->attach($compId)
     * - Remove favorite: auth()->user()->favorites()->detach($compId)
     * - Toggle favorite: auth()->user()->favorites()->toggle($compId)
     * 
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function favorites()
    {
        return $this->belongsToMany(Comp::class, 'favorites');
    }
}
