<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HalaqaNight extends Model
{
    protected $table = 'halaqa_nights';

    protected $fillable = ['circle_name', 'book_name', 'host_name', 'next_on', 'after_isha', 'seats', 'topic'];

    protected $casts = ['next_on' => 'date', 'after_isha' => 'boolean'];
}
