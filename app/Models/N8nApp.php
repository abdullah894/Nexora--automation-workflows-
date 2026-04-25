<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class N8nApp extends Model
{
    protected $table = 'n8n_apps';

    protected $fillable = [
        'name',
        'category',
        'icon',
        'color',
        'description',
        'status',
        'url',
        'token',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
