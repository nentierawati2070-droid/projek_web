<?php

namespace App\Models;

use App\Models\Concerns\HasPublication;
use App\Models\Concerns\HasImages;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasImages, HasPublication;

    protected $table = 'agenda';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'start_at' => 'datetime',
            'end_at' => 'datetime',
        ];
    }
}
