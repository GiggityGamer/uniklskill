<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClubActivity extends Model
{
    use HasFactory;

    /**
     * Table & Primary Key
     */
    protected $table = 'club_activity_db';
    protected $primaryKey = 'activityid';
    public $incrementing = true;
    public $timestamps = false; // disable if no created_at/updated_at

    /**
     * Mass-assignable attributes
     */
    protected $fillable = [
        'clubid',
        'advisor_id',
        'activity_title',
        'activity_desc',
        'activity_date',
        'image_path',
        'isannouncement',
        'status',
    ];

    /**
     * Attribute casting
     */
    protected $casts = [
        'activity_date'  => 'datetime',
        'isannouncement' => 'boolean',
    ];

    // ===========================
    // Relationships
    // ===========================

    /**
     * Each activity belongs to one club
     */
    public function club()
    {
        return $this->belongsTo(Club::class, 'clubid', 'clubid');
    }

    /**
     * Each activity may have one advisor (user)
     */
    public function advisor()
    {
        return $this->belongsTo(User::class, 'advisor_id', 'userid');
    }

    /**
     * Each activity can have many comments
     */
    public function comments()
    {
        return $this->hasMany(ActivityComment::class, 'activityid', 'activityid');
    }

    // ===========================
    // Helper Methods
    // ===========================

    /**
     * Check if this activity is an announcement.
     */
    public function isAnnouncement(): bool
    {
        return $this->isannouncement === true;
    }

    /**
     * Get a human-readable label for type.
     */
    public function typeLabel(): string
    {
        return $this->isAnnouncement() ? 'Announcement' : 'Activity';
    }

    /**
     * Count comments for this activity.
     */
    public function commentCount(): int
    {
        return $this->comments()->count();
    }

    // ===========================
    // Query Scopes
    // ===========================

    /**
     * Scope to only announcements.
     */
    public function scopeAnnouncements($query)
    {
        return $query->where('isannouncement', true);
    }

    /**
     * Scope to only activities (non-announcements).
     */
    public function scopeActivities($query)
    {
        return $query->where('isannouncement', false);
    }

    /**
     * Scope to only approved activities.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope to only pending activities.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Enable Route Model Binding using activityid instead of id.
     */
    public function getRouteKeyName()
    {
        return 'activityid';
    }
}
