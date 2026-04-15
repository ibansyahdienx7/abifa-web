<?php

namespace App\Models\Api;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleUser extends Model
{
    use HasFactory;

    protected $table = 'role_user';
    protected $fillable = [
        'tranidx',
        'rolecode',
        'rolename',
        'canapprove',
        'canedit',
        'candelete',
        'canview',
        'canprint',
        'canexport',
        'canimport',
        'canupload',
        'candownload',
        'description',
        'usercreated',
        'usermodified'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->rolecode)) {
                $model->rolecode = static::generateRandom4Digit();
            }
        });
    }

    /**
     * Generate random 4 digit rolecode (1000-9999), unique dalam tabel.
     */
    public static function generateRandom4Digit(): string
    {
        $maxAttempts = 100;
        for ($i = 0; $i < $maxAttempts; $i++) {
            $code = (string) random_int(1000, 9999);
            if (!static::where('rolecode', $code)->exists()) {
                return $code;
            }
        }
        return substr((string) (microtime(true) * 10000), -4);
    }

    public function getDefatulVisible()
    {
        return [
            'tranidx',
            'rolecode',
            'rolename',
            'canapprove',
            'canedit',
            'candelete',
            'canview',
            'canprint',
            'canexport',
            'canimport',
            'canupload',
            'candownload',
            'description',
            'usercreated',
            'usermodified'
        ];
    }

    private function roleCode()
    {
        $now = Carbon::now();
        // Format: YY (2 digit tahun) + MM (bulan) + dd (hari) + HH (jam) + mm (menit) + SS (detik) + ms (milidetik 2 digit)
        $milliseconds = (int)($now->format('v') / 10); // Convert 3 digit to 2 digit (0-99)
        $rolecode = $now->format('ymdHis') . str_pad((string)$milliseconds, 2, '0', STR_PAD_LEFT);

        return $rolecode;
    }
}
