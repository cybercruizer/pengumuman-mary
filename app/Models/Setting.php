<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public function getNamaSekolahLabel() : string
    {
        return $this->where('key', 'nama_sekolah')->value('value') ?? 'SMK MARY';
    }

    public function getAlamatSekolahLabel() : string
    {
        return $this->where('key', 'alamat_sekolah')->value('value') ?? '-';
    }

    public function getWebsiteLabel() : string
    {
        return $this->where('key', 'website')->value('value') ?? 'http://smkmary.sch.id';
    }

    public function getEmailLabel() : string
    {
        return $this->where('key', 'email')->value('value') ?? 'example@email.com';
    }

    public function getLogoLabel() : string
    {
        return $this->where('key', 'logo')->value('value') ?? '';
    }

    public function getHeaderLabel() : string
    {
        return $this->where('key', 'header')->value('value') ?? '';
    }
}
