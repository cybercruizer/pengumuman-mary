<?php

namespace App\Models;

use App\Models\Student;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    protected $fillable = ['kode', 'nama_kelas'];

    public function students() : HasMany
    {
        return $this->hasMany(Student::class);
    }

}
