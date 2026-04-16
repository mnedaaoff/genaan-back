<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    public $timestamps = false;
    protected $fillable = ['name', 'email', 'phone', 'space_type', 'budget', 'message', 'status', 'created_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }
}
