<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adminvideo extends Model
{
    use HasFactory;

    protected $table = 'adminvideos';

    protected $fillable = [
        'title',
        'video',
    ];
}
