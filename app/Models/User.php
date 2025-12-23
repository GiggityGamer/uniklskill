<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Table and primary key configuration
     */
    protected $table = 'users_db'; // your custom table name
    protected $primaryKey = 'id';   // Laravel default PK must be id
    public $incrementing = true;    // PK is auto-increment
    protected $keyType = 'int';     // PK type

    /**
     * Mass assignable attributes
     */
    protected $fillable = [
        'name',
        'email',
        'userid',   // matrix ID
        'phone',
        'password',
        'role',
    ];

    /**
     * Hidden attributes
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // ===========================
    // Relationships
    // ===========================

    /**
     * Clubs this user advises
     */
    public function advisedClubs()
    {
        return $this->hasMany(Club::class, 'advisor_id', 'userid');
    }

    /**
     * Memberships of the user
     */
    public function memberships()
    {
        return $this->hasMany(ClubMembership::class, 'student_id', 'userid');
    }

    /**
     * Clubs the user is a member of (approved only)
     */
    public function memberClubs()
    {
        return $this->belongsToMany(
            Club::class,
            'club_membership_db', // pivot table
            'student_id',         // FK on pivot
            'clubid'              // related key
        )
        ->withPivot('status', 'is_comStudent')
        ->wherePivot('status', 'approved');
    }

    /**
     * Clubs proposed by the user
     */
    public function proposedClubs()
    {
        return $this->hasMany(Club::class, 'proposer_id', 'userid');
    }

    /**
     * Proposals submitted by the user
     */
    public function proposals()
    {
        return $this->hasMany(ClubProposal::class, 'student_id', 'userid');
    }

    // ===========================
    // Role Helpers
    // ===========================

    public function isAdmin(): bool      { return $this->role === 'admin'; }
    public function isSecretary(): bool  { return $this->role === 'secretary'; }
    public function isStudent(): bool    { return $this->role === 'student'; }
    public function isComStudent(): bool { return $this->role === 'comStudent'; }
    public function isClubAdvisor(): bool{ return $this->role === 'clubAdvisor'; }
    public function isGuest(): bool      { return $this->role === 'guest'; }

    // ===========================
    // Membership / High-Committee Helpers
    // ===========================

    public function isMemberOf(Club $club): bool
    {
        return $this->memberClubs()->where('clubid', $club->clubid)->exists();
    }

    public function isHighCommitteeOf(Club $club): bool
    {
        $membership = $this->memberships()->where('clubid', $club->clubid)->first();
        return $membership ? (bool) $membership->is_comStudent : false;
    }

    public function membershipFor(Club $club): ?ClubMembership
    {
        return $this->memberships()->where('clubid', $club->clubid)->first();
    }

    /**
     * Check if user is advisor of a given club
     */
    public function isAdvisorOf(Club $club): bool
    {
        return $this->advisedClubs()->where('clubid', $club->clubid)->exists();
    }
}
