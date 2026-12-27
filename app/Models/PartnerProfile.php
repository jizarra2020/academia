<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnerProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'professional_title',
        'banner_path',
        'public_email',
        'website',
        'public_phone',
        'social_links',
        'achievements',
        'experiences',
        'skills',
        'is_public',
        'verification_status',
        'verification_doc_front',
        'verification_doc_back',
        'rejection_reason',
    ];

    protected $casts = [
        'social_links' => 'array',
        'achievements' => 'array',
        'experiences' => 'array',
        'skills' => 'array',
        'is_public' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
