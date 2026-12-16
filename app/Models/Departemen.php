<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class Departemen extends Model
{
    protected $table = 'departemens';

    public function lecturers(): HasMany
    {
        return $this->hasMany(Lecturer::class, 'department_id');
    }
}