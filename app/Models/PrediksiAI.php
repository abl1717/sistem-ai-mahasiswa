<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrediksiAI extends Model
{
    protected $table = 'prediksi_ai';

    protected $fillable = [
        'nama',
        'jenis_kelamin',
        'jurusan',
        'generasi',
        'frekuensi_ai',
        'jenis_ai',
        'waktu_ai',
        'tingkat_bantuan_ai',
        'label',
    ];
}
