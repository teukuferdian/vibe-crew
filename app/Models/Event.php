<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['title', 'location', 'date', 'role_needed', 'fee', 'quota', 'status'];

    public function applications()
    {
        return $this->hasMany(EventApplication::class);
    }
}