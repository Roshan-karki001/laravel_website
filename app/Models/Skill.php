<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'icon',
        'category',
        'level',
        'certification',
        'Tools and technology',
    ];

    /**
     * Relationship: Skill belongs to a User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
