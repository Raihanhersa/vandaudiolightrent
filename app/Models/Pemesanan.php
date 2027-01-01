<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';
    protected $primaryKey = 'pemesanan_id';

    protected $fillable = [
        'kode_pemesanan',
        'user_id',
        'portofolio_id',
        'nama_acara',
        'lokasi_acara',
        'tanggal_mulai',
        'tanggal_selesai',
        'durasi_hari',
        'no_telepon',
        'catatan',
        'rekening_id',
        'total_harga',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'total_harga' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function portofolio()
    {
        return $this->belongsTo(Portofolio::class, 'portofolio_id', 'portofolio_id');
    }

    public function rekening()
    {
        return $this->belongsTo(Rekening::class, 'rekening_id', 'rekening_id');
    }

    public function details()
    {
        return $this->hasMany(PemesananDetail::class, 'pemesanan_id', 'pemesanan_id');
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'bg-warning text-dark',
            'dikonfirmasi' => 'bg-info text-dark',
            'selesai' => 'bg-success',
            'dibatalkan' => 'bg-danger',
            default => 'bg-secondary',
        };
    }

    public function getStatusAdminBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'bg-label-warning',
            'dikonfirmasi' => 'bg-label-info',
            'selesai' => 'bg-label-success',
            'dibatalkan' => 'bg-label-danger',
            default => 'bg-label-secondary',
        };
    }
}
