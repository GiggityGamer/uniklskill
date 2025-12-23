<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Club extends Model
{
    use HasFactory;

    /**
     * Table & Primary Key
     */
    protected $table = 'club_db';
    protected $primaryKey = 'clubid';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = true;

    /**
     * Mass-assignable attributes
     */
    protected $fillable = [
        'advisor_id',
        'clubname',
        'clubdesc',
        'club_banner',
        'club_image',
        'status',
        'proposer_id',
        'pdf_path',
        'clubdate',
    ];

    /**
     * Attribute casting
     */
    protected $casts = [
        'clubdate' => 'datetime',
    ];

    // ===========================
    // Relationships
    // ===========================

    public function advisor()
    {
        return $this->belongsTo(User::class, 'advisor_id', 'userid');
    }

    public function proposer()
    {
        return $this->belongsTo(User::class, 'proposer_id', 'userid');
    }

    public function memberships()
    {
        return $this->hasMany(ClubMembership::class, 'clubid', 'clubid');
    }

    public function approvedMembers()
    {
        return $this->memberships()->where('status', 'approved');
    }

    public function pendingRequests()
    {
        return $this->memberships()->where('status', 'pending');
    }

    public function rejectedMembers()
    {
        return $this->memberships()->where('status', 'rejected');
    }

    public function highComMembers()
    {
        return $this->memberships()
            ->where('status', 'approved')
            ->where('is_comStudent', true);
    }

    public function activities()
    {
        return $this->hasMany(ClubActivity::class, 'clubid', 'clubid');
    }

    // ===========================
    // Helper Methods
    // ===========================

    public function hasAdvisor(): bool
    {
        return !is_null($this->advisor_id);
    }

    public function assignAdvisor(User $advisor): void
    {
        $this->advisor_id = $advisor->userid;
        $this->save();
    }

    public function removeAdvisor(): void
    {
        $this->advisor_id = null;
        $this->save();
    }

    /**
     * Check if a given user is a member of this club.
     */
    public function isMember(User $user): bool
    {
        return $this->approvedMembers()
            ->where('student_id', $user->userid)
            ->exists();
    }

    /**
     * Check if a given user has a pending join request.
     */
    public function hasPendingRequest(User $user): bool
    {
        return $this->pendingRequests()
            ->where('student_id', $user->userid)
            ->exists();
    }

    /**
     * Check if a given user is part of the high committee.
     */
    public function isHighCommittee(User $user): bool
    {
        return $this->highComMembers()
            ->where('student_id', $user->userid)
            ->exists();
    }

    /**
     * Count approved members in the club.
     */
    public function memberCount(): int
    {
        return $this->approvedMembers()->count();
    }

    /**
     * Get the latest activities for the club.
     */
    public function latestActivities(int $limit = 5)
    {
        return $this->activities()
            ->orderBy('activity_date', 'desc')
            ->take($limit)
            ->get();
    }

    // ===========================
    // Query Scopes
    // ===========================

    /**
     * Scope to only active clubs.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to clubs with pending proposals.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to clubs with rejected status.
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    // ===========================
    // Route Binding
    // ===========================

    /**
     * Ensure route model binding uses clubid instead of id
     */
    public function getRouteKeyName()
    {
        return 'clubid';
    }
}
