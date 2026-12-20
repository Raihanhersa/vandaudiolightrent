<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortofolioFoto extends Model
{
    protected $table = 'portofolio_foto';
    protected $primaryKey = 'foto_id';
    protected $fillable = ['portofolio_id', 'filename'];

    public function portofolio()
    {
        return $this->belongsTo(Portofolio::class, 'portofolio_id', 'portofolio_id');
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->filename);
    }
}
