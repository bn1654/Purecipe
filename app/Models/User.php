<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $login
 * @property int|null $avatar_id
 * @property Carbon|null $registration_date
 * @property int $role_id
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password', 'login', 'avatar_id', 'registration_date', 'role_id'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'registration_date' => 'date',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }


    /**
     * Determine whether the user has the administrator role.
     */
    public function isAdmin(): bool
    {
        return $this->role?->name === Role::ADMIN;
    }


    // ===== Relationships =====

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function avatar()
    {
        return $this->belongsTo(Image::class, 'avatar_id');
    }

    public function recipes()
    {
        return $this->hasMany(Recipe::class, 'author_id');
    }

    public function commentaries()
    {
        return $this->hasMany(Commentary::class, 'author_id');
    }

    /**
     * Recipe votes cast by this user (the "likes" pivot table).
     */
    public function recipeLikes()
    {
        return $this->belongsToMany(Recipe::class, 'likes')
            ->withPivot('is_like');
    }

    /**
     * Commentary votes cast by this user (the "commentary_likes" pivot table).
     */
    public function commentaryLikes()
    {
        return $this->belongsToMany(Commentary::class, 'commentary_likes')
            ->withPivot('is_like');
    }

    public function recipeReports()
    {
        return $this->hasMany(RecipeReport::class, 'author_id');
    }

    public function commentaryReports()
    {
        return $this->hasMany(CommentaryReport::class, 'author_id');
    }
}
