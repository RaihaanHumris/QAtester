<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cheklist extends Model
{
    protected $fillable = ['fitur', 'deskripsi', 'implementator', 'status', 'catatan'];
}
