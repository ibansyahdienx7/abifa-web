<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmSPrefrensi extends Model
{
    use HasFactory;

    protected $table = 'sm_s_prefrensi';
    protected $fillable = ['branchcode', 'tranidx', 'prefix', 'suffix', 'description', 'usercreated', 'usermodified'];

    public function getDefatulVisible()
    {
        return ['branchcode', 'tranidx', 'prefix', 'suffix', 'description', 'usercreated', 'usermodified'];
    }
}
