<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class bugtester extends Model
{
    protected $fillable = ['judul', 'langkah', 'severity', 'status', 'tester'];
}
