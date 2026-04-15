<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterBranch extends Model
{
    use HasFactory;

    protected $table = 'master_branch';
    protected $fillable = [
        'branchcode', 'branchname', 'address', 'phone', 'email',
        'isactive', 'usercreated', 'usermodified'
    ];

    protected $casts = [
        'isactive' => 'boolean',
    ];

    public function layanan()
    {
        return $this->hasMany(MasterLayanan::class, 'branchcode', 'branchcode');
    }

    public function clients()
    {
        return $this->hasMany(MasterClient::class, 'branchcode', 'branchcode');
    }

    public function ticketing()
    {
        return $this->hasMany(MasterTicketing::class, 'branchcode', 'branchcode');
    }
}
