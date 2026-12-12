<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'is_available'])]
#[Hidden(['password', 'remember_token'])]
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
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_available' => 'boolean',
        ];
    }

    /**
     * Determine whether this user has admin privileges.
     */
    public function isAdmin(): bool
    {
        return ($this->role ?? UserRole::Admin) === UserRole::Admin;
    }

    /**
     * Determine whether this user is a customer support agent.
     */
    public function isCs(): bool
    {
        return $this->role === UserRole::Cs;
    }

    /**
     * Support tickets assigned to this user.
     *
     * @return HasMany<SupportTicket, $this>
     */
    public function assignedTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class, 'assigned_to');
    }

    /**
     * Customer support ratings attributed to this user.
     *
     * @return HasMany<SupportRating, $this>
     */
    public function supportRatings(): HasMany
    {
        return $this->hasMany(SupportRating::class, 'agent_id');
    }
}
