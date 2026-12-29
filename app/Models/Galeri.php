<?php

namespace App\Models;

use App\Models\Concerns\HasPublication;
use App\Models\Concerns\HasImages;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use HasImages, HasPublication;

    protected $table = 'galeri';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'taken_at' => 'date',
        ];
    }
}
