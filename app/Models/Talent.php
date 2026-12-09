<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Talent extends Model
{
    use HasFactory;

    // Tambahkan baris ini agar model mengarah ke tabel 'talents' (jamak)
    protected $table = 'talents';

    protected $casts = [
    'category' => 'array',
];

    protected $fillable = [
        'user_id',
        'name',             // Ditambahkan agar nama tersimpan
        'nickname',         // Ditambahkan agar nama panggilan tersimpan
        'age',              // Ditambahkan agar usia tersimpan
        'category',
        'city',
        'address',
        'phone',
        'bio',
        'cv',
        'selfie_photo',
        'fullbody_photo',
        'action_photo',
        'video_profile',     // Ditambahkan agar foto aksi event tersimpan
        'status',
        'height',
        'weight',
        'experience_years',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function media()
    {
        return $this->hasMany(TalentMedia::class);
    }
}