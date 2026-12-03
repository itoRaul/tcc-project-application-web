<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'device_id',
        'alert_type',
        'message',
        'is_resolved',
        'created_at',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'is_resolved' => 'boolean',
        ];
    }

    public function device()
    {
        return $this->belongsTo(Device::class);
    }

    public function reading()
    {
        return $this->belongsTo(Reading::class);
    }
}