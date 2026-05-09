<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * FIX: Added all migration fields to fillable.
     * Previously only name, email, and password were present.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'blood_group',
        'phone',
        'latitude',
        'longitude',
        'is_verified',
        'is_blocked',
        'is_donor',
        'donor_registered_at',
        'last_donation_at',
        'total_donations',
        'donor_points',
    ];

    /**
     * The attributes that should be hidden for serialization.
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
            'password'          => 'hashed',
            'is_verified'       => 'boolean',
            'is_blocked'        => 'boolean',
            'is_donor'          => 'boolean',
            'donor_registered_at' => 'datetime',
            'last_donation_at'  => 'date',
        ];
    }

    public function isEligibleToDonate(): bool
    {
        if (! $this->is_donor) {
            return false;
        }

        if (! $this->last_donation_at) {
            return true;
        }

        return $this->last_donation_at->lte(now()->subMonths(3));
    }

    public function nextDonationEligibleDate(): ?Carbon
    {
        if (! $this->last_donation_at) {
            return null;
        }

        return $this->last_donation_at->copy()->addMonths(3);
    }

    public function donorBadges(): array
    {
        $badges = [];

        if ($this->total_donations >= 1) {
            $badges[] = ['label' => 'First Time', 'color' => 'blue'];
        }

        if ($this->total_donations >= 5) {
            $badges[] = ['label' => 'Hero', 'color' => 'yellow'];
        }

        if ($this->total_donations >= 10) {
            $badges[] = ['label' => 'Lifesaver', 'color' => 'green'];
        }

        return $badges;
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is blood bank
     */
    public function isBloodBank(): bool
    {
        return $this->role === 'blood_bank';
    }

    /**
     * Blood bank profile relationship
     */
    public function bloodBank()
    {
        return $this->hasOne(BloodBank::class);
    }

    /**
     * Blood requests by this user
     */
    public function bloodRequests()
    {
        return $this->hasMany(BloodRequest::class);
    }

    /**
     * Events this user has registered for
     */
    public function registeredEvents()
    {
        return $this->belongsToMany(Event::class)->withTimestamps();
    }
}
