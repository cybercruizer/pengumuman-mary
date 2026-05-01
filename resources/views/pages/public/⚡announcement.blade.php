<?php

use Livewire\Component;
use App\Models\Student;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;

new class extends Component {
    public $nis;
    public $tanggal_lahir;
    public $message = null;
    public $isError = false;

    public function checkStatus()
    {
        $this->validate([
            'nis' => 'required',
            'tanggal_lahir' => 'required|date'
        ]);

        // Eager load relasi untuk ditampilkan di PDF nanti
        $student = Student::with(['academicYear', 'major', 'schoolClass'])
            ->where('nis', $this->nis)
            ->where('tanggal_lahir', $this->tanggal_lahir)
            ->first();

        if ($student) {
            $this->message = "Data ditemukan! Sedang mengunduh dokumen...";
            $this->isError = false;

            // Render PDF dan paksa browser untuk mendownload
            $pdf = Pdf::loadView('pdf.announcement', compact('student'));

            return response()->streamDownload(function () use ($pdf) {
                echo $pdf->output();
            }, 'SKL_' . $student->nis . '.pdf');

        } else {
            $this->message = "Data tidak ditemukan. Pastikan NIS dan Tanggal Lahir benar.";
            $this->isError = true;
        }
    }

    public function render()
    {
        // Ambil waktu pengumuman dari setting
        $setting = Setting::where('key', 'announcement_date')->first();
        $announcementDate = $setting ? $setting->value : now()->subDay()->toDateTimeString();

        return $this->view(['announcementDate' => $announcementDate]);
    }
}
?>
<div class="max-w-lg mx-auto py-12" x-data="{ 
         targetDate: new Date('{{ $announcementDate }}').getTime(),
         now: new Date().getTime(),
         isOpen: false,
         days: 0, hours: 0, minutes: 0, seconds: 0,
         startTimer() {
             this.updateTimer();
             setInterval(() => { this.updateTimer() }, 1000);
         },
         updateTimer() {
             this.now = new Date().getTime();
             let distance = this.targetDate - this.now;
             if (distance < 0) {
                 this.isOpen = true;
             } else {
                 this.days = Math.floor(distance / (1000 * 60 * 60 * 24));
                 this.hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                 this.minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                 this.seconds = Math.floor((distance % (1000 * 60)) / 1000);
             }
         }
     }" x-init="startTimer()">

    <!-- Header Logo / Title -->
    <div class="text-center mb-8">
        <div
            class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-primary text-primary-content mb-4 shadow-sm">
            <x-icon name="o-academic-cap" class="w-8 h-8" />
        </div>
    </div>

    <!-- Countdown Section (Tampil jika waktu belum sampai) -->
    <div x-show="!isOpen" style="display: none;" class="text-center">
        <x-header title="Pengumuman Belum Dibuka" subtitle="Surat keterangan kelulusan dapat diakses dalam waktu:"
            separator />

        <div class="flex justify-center gap-4 mt-8">
            <x-card class="text-center px-2 py-3 min-w-[80px] shadow-sm bg-base-100">
                <div class="text-2xl font-bold text-base-content" x-text="days"></div>
                <div class="text-xs text-base-content/70 uppercase tracking-wider font-semibold">Hari</div>
            </x-card>
            <x-card class="text-center px-2 py-3 min-w-[80px] shadow-sm bg-base-100">
                <div class="text-2xl font-bold text-base-content" x-text="hours"></div>
                <div class="text-xs text-base-content/70 uppercase tracking-wider font-semibold">Jam</div>
            </x-card>
            <x-card class="text-center px-2 py-3 min-w-[80px] shadow-sm bg-base-100">
                <div class="text-2xl font-bold text-base-content" x-text="minutes"></div>
                <div class="text-xs text-base-content/70 uppercase tracking-wider font-semibold">Menit</div>
            </x-card>
            <x-card class="text-center px-2 py-3 min-w-[80px] shadow-sm bg-base-100">
                <div class="text-2xl font-bold text-base-content" x-text="seconds"></div>
                <div class="text-xs text-base-content/70 uppercase tracking-wider font-semibold">Detik</div>
            </x-card>
        </div>
    </div>

    <!-- Form Cek Kelulusan Section (Tampil jika sudah waktunya) -->
    <div x-show="isOpen" style="display: none;" x-transition>
        <x-card title="Cek Status Kelulusan" subtitle="Masukkan NIS dan Tanggal Lahir untuk mengunduh SKL." shadow
            class="bg-base-100">

            <!-- Alert Pesan Error / Sukses -->
            @if ($message)
                <x-alert icon="{{ $isError ? 'o-exclamation-triangle' : 'o-check-circle' }}"
                    class="{{ $isError ? 'alert-error' : 'alert-success' }} mb-6 shadow-sm">
                    {{ $message }}
                </x-alert>
            @endif

            <x-form wire:submit="checkStatus">
                <x-input wire:model="nis" label="Nomor Induk Siswa (NIS)" placeholder="Contoh: 12345"
                    icon="o-identification" required />

                <x-input type="date" wire:model="dob" label="Tanggal Lahir" icon="o-calendar" required />

                <x-slot:actions>
                    <x-button type="submit" label="Cek & Unduh PDF" icon="o-magnifying-glass" class="btn-primary w-full"
                        spinner="checkStatus" />
                </x-slot:actions>
            </x-form>
        </x-card>
    </div>
</div>