<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityComment extends Model
{
    use HasFactory;

    protected $table = 'activity_comment_db';
    protected $primaryKey = 'comment_id';
    public $incrementing = true;

    // If your table does not have created_at/updated_at columns
    public $timestamps = false;

    protected $fillable = [
        'activityid',
        'userid',
        'comment',
        'image_path',
        'comment_date', // custom timestamp
    ];

    protected $casts = [
        'comment_date' => 'datetime', // Carbon instance
    ];

    /**
     * Relationship: Comment belongs to a User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'userid', 'userid');
    }

    /**
     * Relationship: Comment belongs to a ClubActivity
     */
    public function activity()
    {
        return $this->belongsTo(ClubActivity::class, 'activityid', 'activityid');
    }
}
