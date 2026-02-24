<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class LsMDocument extends Model
{
    protected $table = 'ls_m_document';

    public $incrementing = false;

    protected $primaryKey = null;

    public $timestamps = false;

    protected $fillable = [
        'accountid', 'refno', 'docno', 'doccode', 'signtype', 'doctype',
        'filename', 'pathname', 'issuspend', 'usercreated', 'datecreated',
        'filetype_verifikasi', 'filename_verifikasi', 'pathname_verifikasi',
    ];

    protected $casts = [
        'issuspend' => 'boolean',
        'datecreated' => 'datetime',
    ];

    /**
     * Relasi ke MasterTicketing via refno = number_master_ticketing, accountid = branchcode
     */
    public function ticketing()
    {
        return $this->belongsTo(MasterTicketing::class, 'refno', 'number_master_ticketing')
            ->whereColumn('ls_m_document.accountid', 'master_ticketing.branchcode');
    }
}
