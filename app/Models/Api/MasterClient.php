<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterClient extends Model
{
    use HasFactory;

    protected $table = 'master_client';
    protected $fillable = [
        'branchcode', 'tranidx', 'number_master_client',
        'client_name', 'company_name', 'address', 'phone', 'email', 'logo',
        'sort_order', 'usercreated', 'usermodified'
    ];

    public function branch()
    {
        return $this->belongsTo(MasterBranch::class, 'branchcode', 'branchcode');
    }
}
