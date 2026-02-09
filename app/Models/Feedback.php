<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Aspiration;
use App\Models\User;

class Feedback extends Model
{
    protected $fillable = [
        'id',
        'isi_feedback',
        'tanggal_feedback',
        'aspiration_id',
        'admin_id'
    ];

    protected $casts = [
        'tanggal_feedback' => 'datetime',
    ];

    public function aspiration()
    {
        return $this->belongsTo(Aspiration::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
