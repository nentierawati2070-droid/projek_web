<?php

namespace App\Models;

use App\Models\Concerns\HasPublication;
use App\Models\Concerns\HasImages;
use Illuminate\Database\Eloquent\Model;

class Eskul extends Model
{
    use HasImages, HasPublication;

    protected $table = 'eskul';

    protected $guarded = ['id'];
}
