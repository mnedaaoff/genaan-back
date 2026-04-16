<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    public $timestamps = false;
    protected $fillable = ['admin_id', 'title', 'slug', 'content', 'excerpt', 'image', 'created_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }
}
