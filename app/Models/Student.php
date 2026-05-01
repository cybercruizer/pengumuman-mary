<?php

namespace App\Models;

use App\Models\AcademicYear;
use App\Models\Major;
use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    protected $fillable = [
        'nis',
        'nisn',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'nama_ortu',
        'status',
        'academic_year_id',
        'major_id',
        'school_class_id',
    ];

    public function academicYear() : BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function major() : BelongsTo
    {
        return $this->belongsTo(Major::class);
    }

    public function schoolClass() : BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function getJenisKelaminLabel()
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function getStatusLabel()
    {
        return $this->status === 'L' ? 'LULUS' : 'TIDAK LULUS';
    }

    public function getTanggalLahirLabel()
    {
        return \Carbon\Carbon::parse($this->tanggal_lahir)->format('d F Y');
    }
}
