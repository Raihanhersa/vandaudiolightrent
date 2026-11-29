<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operator extends Model
{
    protected $table = 'operator';
    protected $primaryKey = 'operator_id';
    protected $fillable = [
        'nama_operator', 'email', 'no_telepon',
        'spesialisasi', 'tanggal_bergabung', 'status',
    ];
    public function scopeFilter($query, $request)
{
    foreach (['spesialisasi', 'status'] as $kolom) {
        if ($request->filled($kolom)) {
            $query->where($kolom, $request->input($kolom));
        }
    }

    return $query;
}
public function scopeSearch($query, $request)
{
    if ($request->filled('cari')) {
        $kata = $request->input('cari');

        $query->where(function ($q) use ($kata) {
            $q->where('nama_operator', 'like', "%{$kata}%")
              ->orWhere('email', 'like', "%{$kata}%")
              ->orWhere('no_telepon', 'like', "%{$kata}%");
        });
    }

    return $query;
}
}
