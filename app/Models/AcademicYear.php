<?php

namespace App\Models;

use App\Models\Student;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicYear extends Model
{
    protected $fillable = [
        'name',
        'is_active',
    ];

    public function students() : HasMany
    {
        return $this->hasMany(Student::class);
    }
}
