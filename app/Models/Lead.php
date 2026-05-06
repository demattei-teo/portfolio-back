<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    public const SERVICES = [
        'necesito una pagina web',
        'tengo una idea',
        'necesito un sistema',
    ];

    protected $fillable = [
        'service',
        'email',
        'description',
        'detail_idea',
        'phone',
        'detail_system',
        'name',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
