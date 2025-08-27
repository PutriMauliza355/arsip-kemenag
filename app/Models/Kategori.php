<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategoris'; // penting!

    protected $fillable = ['nama'];

    public function dokumens()
    {
        return $this->hasMany(Dokumen::class, 'kategori_id');
    }
}
