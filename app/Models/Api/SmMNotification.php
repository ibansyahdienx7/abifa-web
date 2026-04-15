<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class SmMNotification extends Model
{
    protected $table = 'sm_m_notification';

    protected $fillable = [
        'receiverusername', 'senderusername', 'apps', 'tranidx', 'refnumber',
        'type', 'title', 'message', 'isread', 'createdat', 'branchcode',
    ];

    protected $casts = [
        'isread' => 'boolean',
        'createdat' => 'datetime',
    ];

    public $timestamps = false;

    /**
     * Boot: set createdat otomatis jika kosong
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->createdat)) {
                $model->createdat = now();
            }
        });
    }
}
