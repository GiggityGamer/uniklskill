<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClubProposal extends Model
{
    use HasFactory;

    protected $table = 'club_activity_proposal_db';
    protected $primaryKey = 'proposalid';
    public $incrementing = true;
    public $timestamps = false; // disable created_at/updated_at if not in table

    protected $fillable = [
        'clubid',
        'proposal_title',
        'proposal_desc',
        'proposal_date',
        'pdf_path',
        'status',
        'is_comStudent',
        'student_id',
        'image_path',
        'mark',
    ];

    /**
     * Relationships
     */

    // Club this proposal belongs to
    public function club()
    {
        return $this->belongsTo(Club::class, 'clubid', 'clubid');
    }

    // Student who submitted the proposal
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id', 'userid');
    }

    // Membership record of the student in the club
    public function membership()
    {
        return $this->belongsTo(ClubMembership::class, 'student_id', 'student_id')
                    ->whereColumn('clubid', 'clubid');
    }

    /**
     * Query scopes for convenience
     */

    // Scope: pending proposals
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Scope: approved proposals
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    // Scope: rejected proposals
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}
