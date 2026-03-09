<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PortalService extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'audiences' => 'array',
        'sop' => 'array',
        'is_active' => 'boolean',
    ];
}
