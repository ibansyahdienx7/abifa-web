<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterLayanan extends Model
{
    use HasFactory;

    protected $table = 'master_layanan';
    protected $fillable = [
        'branchcode', 'tranidx', 'number_master_layanan',
        'service_category', 'service_name', 'description', 'sort_order',
        'usercreated', 'usermodified'
    ];

    public function branch()
    {
        return $this->belongsTo(MasterBranch::class, 'branchcode', 'branchcode');
    }
}
