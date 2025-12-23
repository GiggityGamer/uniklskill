<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClubMembership extends Model
{
    use HasFactory;

    protected $table = 'club_membership_db';
    protected $primaryKey = 'membership_id';
    public $incrementing = true;
    public $timestamps = false; // set to true if you have created_at/updated_at

    protected $fillable = [
        'student_id',
        'clubid',
        'status',
        'approved_by',
        'approved_at',
        'is_comStudent',
        'mark',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'approved_at'   => 'datetime',
        'is_comStudent' => 'boolean',
        'mark'          => 'integer',
    ];

    /**
     * Relationships
     */

    // Student who is the member
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id', 'userid');
    }

    // Staff/admin who approved the membership
    public function approvedByUser()
    {
        return $this->belongsTo(User::class, 'approved_by', 'userid');
    }

    // Club of the membership
    public function club()
    {
        return $this->belongsTo(Club::class, 'clubid', 'clubid');
    }

    // Proposals submitted by this membership's student in the same club
    public function proposals()
    {
        return $this->hasMany(ClubProposal::class, 'student_id', 'student_id')
                    ->whereColumn('clubid', 'clubid');
    }

    /**
     * Query scopes
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}
