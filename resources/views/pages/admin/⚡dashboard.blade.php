<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Student;
use App\Models\AcademicYear;
use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;

new class extends Component {
    use WithFileUploads;

    public $file;
    public $successMessage = '';
    public $errorMessage = '';

    public function importData()
    {
        $this->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048'
        ]);

        try {
            Excel::import(new StudentsImport, $this->file->path());
            $this->successMessage = 'Data siswa berhasil diimport ke Tahun Ajaran yang aktif!';
            $this->errorMessage = '';
        } catch (\Exception $e) {
            $this->errorMessage = $e->getMessage();
            $this->successMessage = '';
        }

        $this->reset('file'); // Kosongkan file input
    }

    public function render()
    {
        // Eager load semua relasi agar query lebih optimal
        $students = Student::with(['academicYear', 'major', 'schoolClass'])->get();
        $activeYear = AcademicYear::where('is_active', true)->first();

        return $this->view(['students' => $students, 'activeYear' => $activeYear]);
    }
};
?>

<div class="max-w-6xl mx-auto space-y-8">

    <!-- Page Header -->
    <x-header title="Manajemen Kelulusan" subtitle="Kelola data siswa dan import file Excel kelulusan.">
        <x-slot:actions>
            <x-badge value="Total: {{ $students->count() }} Siswa" class="badge-neutral" />
        </x-slot:actions>
    </x-header>

    <!-- Alert Sukses Import -->
    @if($successMessage)
        <x-alert icon="o-check-circle" class="alert-success shadow-sm">
            {{ $successMessage }}
        </x-alert>
    @endif

    <!-- Section Import Excel -->
    <x-card title="Import Data Siswa" shadow class="bg-base-100">
        <x-form wire:submit="importData" class="flex flex-col sm:flex-row sm:items-start gap-4">
            <div class="flex-1">
                <x-file wire:model="file" label="Pilih File (.xlsx, .csv)" accept=".xlsx,.xls,.csv" required />
            </div>

            <div class="pt-7"> <!-- Menyejajarkan tombol dengan input -->
                <x-button type="submit" label="Import Data" icon="o-arrow-up-tray" class="btn-primary w-full sm:w-auto"
                    spinner="importData" />
            </div>
        </x-form>
    </x-card>

    <!-- Header Konfigurasi Mary UI Table -->
    @php
        $headers = [
            ['key' => 'nis', 'label' => 'NIS'],
            ['key' => 'name', 'label' => 'Nama Lengkap'],
            ['key' => 'dob', 'label' => 'Tanggal Lahir'],
            ['key' => 'status', 'label' => 'Status'],
        ];
    @endphp

    <!-- Section Tabel Siswa -->
    <x-card title="Daftar Siswa" shadow class="bg-base-100">
        <x-table :headers="$headers" :rows="$students" striped>

            <!-- Custom Format untuk Kolom Tanggal Lahir -->
            @scope('cell_dob', $s)
            {{ \Carbon\Carbon::parse($s->dob)->format('d F Y') }}
            @endscope

            <!-- Custom Format untuk Kolom Status -->
            @scope('cell_status', $s)
            @if(strtoupper($s->status) === 'LULUS')
                <x-badge value="LULUS" class="badge-success" />
            @else
                <x-badge value="TIDAK LULUS" class="badge-error" />
            @endif
            @endscope

            <!-- Pesan Jika Kosong -->
            <x-slot:empty>
                <div class="text-center py-8">
                    <x-icon name="o-inbox" class="w-12 h-12 mx-auto mb-3 text-base-content/30" />
                    <div class="text-base-content/50">Belum ada data siswa. Silakan import file Excel terlebih dahulu.
                    </div>
                </div>
            </x-slot:empty>

        </x-table>
    </x-card>

</div>