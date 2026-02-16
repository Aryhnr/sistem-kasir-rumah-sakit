<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Insurance extends Model
{
    use HasUuids;

    protected $fillable = ['id', 'name'];

    public $incrementing = false;
    protected $keyType = 'string';
}