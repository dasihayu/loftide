<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShortSubscriber extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'email',
        'source_slug',
    ];
}
