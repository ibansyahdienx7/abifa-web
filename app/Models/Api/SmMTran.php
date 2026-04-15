<?php

namespace App\Models\Api;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SmMTran extends Model
{
    use HasFactory;

    protected $table = 'sm_m_tran';
    protected $fillable = ['tranidx', 'tranname', 'tranformname', 'trantype', 'needapproval', 'description', 'usercreated', 'usermodified'];

    public function getDefatulVisible()
    {
        return ['tranidx', 'tranname', 'tranformname', 'trantype', 'needapproval', 'usercreated', 'usermodified'];
    }

    private function tranCode()
    {
        $now = Carbon::now();

        $smMTran = SmMTran::orderBy('tranidx', 'desc')->first();
        if ($smMTran) {
            $tranidx = $smMTran->tranidx;
        } else {
            $tranidx = 1;
        }

        $tranidx = $tranidx + 1;
        $tranidx = str_pad($tranidx, 3, '0', STR_PAD_LEFT);
        $tranidx = $now->format('ymd') . $tranidx;
        return $tranidx;
    }
}
