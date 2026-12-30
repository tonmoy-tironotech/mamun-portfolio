<?php

namespace App\Models;

use Database\Factories\TeamPhotoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['caption', 'year', 'image'])]
class TeamPhoto extends Model
{
    /** @use HasFactory<TeamPhotoFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['year' => 'integer'];
    }
}
