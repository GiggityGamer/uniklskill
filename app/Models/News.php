<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $table = 'news_db';
    protected $primaryKey = 'news_id';
    public $incrementing = true;

    protected $fillable = ['title', 'description', 'image_path', 'posted_at'];
}
