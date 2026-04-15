<?php

namespace App\Models\Api;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class UserLogM extends Model
{
    use HasFactory;

    protected $table = 'user_log_m';
    protected $fillable = ['username', 'logincode', 'logindate', 'logoutdate'];

    public function getDefatulVisible()
    {
        return ['username', 'logincode', 'logindate', 'logoutdate'];
    }

    private function loginCode()
    {
        $now = Carbon::now();
        // Format: YY (2 digit tahun) + MM (bulan) + dd (hari) + HH (jam) + mm (menit) + SS (detik) + ms (milidetik 2 digit)
        $milliseconds = (int)($now->format('v') / 10); // Convert 3 digit to 2 digit (0-99)
        $logincode = $now->format('ymdHis') . str_pad((string)$milliseconds, 2, '0', STR_PAD_LEFT);

        return $logincode;
    }
}
