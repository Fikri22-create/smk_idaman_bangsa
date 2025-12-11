<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use SoftDeletes;
    use HasFactory;
    protected $fillable = [
        'nama',
        'email',
        'nis',
        'jenis_kelamin',
        'rombel',
        'password',
    ];

    public function notes()
    {
        return $this->hasMany(Note::class);
    }
}
