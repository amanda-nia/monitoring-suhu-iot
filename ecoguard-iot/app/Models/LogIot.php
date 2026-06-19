<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; // Perbaikan: import namespace Eloquent yang benar

class LogIot extends Model
{
    use HasFactory;

    // Menentukan nama tabel di database agar sinkron dengan file migration Anda
    protected $table = 'log_iots';

    // WAJIB ADA: Mengizinkan kolom-kolom ini ditulis oleh data dari ESP32
    protected $fillable = [
        'suhu',
        'sensor_api',
        'latitude',
        'longitude'
    ];
}