<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $guarded = ['*'];

    protected $hidden = ['submission_digest'];

    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }
}
