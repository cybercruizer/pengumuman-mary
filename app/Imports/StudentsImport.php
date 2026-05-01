<?php

namespace App\Imports;

use App\Models\AcademicYear;
use App\Models\Major;
use App\Models\SchoolClass;
use App\Models\Student;
use Maatwebsite\Excel\Concerns\ToModel;

class StudentsImport implements ToModel
{
    protected $activeYearId;

    public function __construct()
    {
        // Cari tahun ajaran yang sedang aktif
        $activeYear = AcademicYear::where('is_active', true)->first();
        
        if (!$activeYear) {
            throw new \Exception("Tidak ada Tahun Ajaran yang aktif. Silahkan set minimal satu Tahun Ajaran menjadi aktif.");
        }

        $this->activeYearId = $activeYear->id;
    }

    public function model(array $row)
    {
        // Cari ID Jurusan dan Kelas berdasarkan kode dari Excel
        $major = Major::where('kode', $row['kode_jurusan'])->first();
        $schoolClass = SchoolClass::where('kode', $row['kode_kelas'])->first();

        return new Student([
            'academic_year_id' => $this->activeYearId,
            'major_id'         => $major ? $major->id : null,
            'school_class_id'  => $schoolClass ? $schoolClass->id : null,
            'nis'              => $row['nis'],
            'nisn'             => $row['nisn'],
            'nama'             => $row['nama'],
            'jenis_kelamin'    => $row['jenis_kelamin'],
            'tempat_lahir'     => $row['tempat_lahir'],
            'tanggal_lahir'    => $row['tanggal_lahir'],
            'nama_ortu'        => $row['nama_ortu'],
            'status'           => $row['status'],
        ]);
    }
}
