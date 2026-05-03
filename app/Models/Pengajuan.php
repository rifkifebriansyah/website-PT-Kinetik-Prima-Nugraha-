<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    protected $table = 'pengajuan';

    protected $fillable = [
        'user_id',
        'pegawai_id',
        'alasan',
        'tanggal',
        'status',
        'struk_pdf_path',
        'struk_sent_at',
        'struk_sent_by',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'struk_sent_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function items()
    {
        return $this->hasMany(PengajuanItem::class);
    }

    public function strukSender()
    {
        return $this->belongsTo(User::class, 'struk_sent_by');
    }
}

