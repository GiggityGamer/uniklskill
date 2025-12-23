<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'notifications_db';
    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = [
        'receiver_id', 'title', 'message', 'link', 'is_read'
    ];

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id', 'userid');
    }
}
