<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'jenis_surat',
    'keperluan',
    'nama_pemohon',
    'nama_meninggal',
    'nama_pelapor',
    'alamat_domisili',
    'nama_usaha',
    'jenis_usaha',
    'nama_lengkap',
    'nama_alias',
    'status',
    'nomor_surat',
    'file_pdf',
    'catatan_admin'
];


    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
