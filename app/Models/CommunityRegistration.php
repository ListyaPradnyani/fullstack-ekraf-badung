<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommunityRegistration extends Model
{
    protected $fillable = [
        'nama_komunitas',
        'slug',
        'nama_pengurus',
        'no_wa',
        'email',
        'instagram',
        'deskripsi',
        'status',
    ];
}
