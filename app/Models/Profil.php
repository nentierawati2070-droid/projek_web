<?php

namespace App\Models;

use App\Models\Concerns\HasImages;
use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    use HasImages;

    protected string $coverColumn = 'hero_image';

    protected $table = 'profil';

    protected $guarded = ['id'];
}
