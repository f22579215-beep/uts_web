<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'nim', 'description', 'photo_path'])]
class Biodata extends Model
{
    protected $table = 'biodata';
}
