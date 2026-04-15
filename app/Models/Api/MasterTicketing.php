<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterTicketing extends Model
{
    use HasFactory;

    protected $table = 'master_ticketing';
    protected $fillable = [
        'branchcode', 'tranidx', 'number_master_ticketing',
        'subject', 'description', 'status', 'priority', 'sort_order',
        'usercreated', 'usermodified'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->number_master_ticketing)) {
                $model->number_master_ticketing = static::generateRandom4Digit();
            }
            if (empty($model->tranidx)) {
                $model->tranidx = 'TICKETING';
            }
        });
    }

    /**
     * Generate random 4 digit number (1000-9999), unique dalam tabel
     */
    public static function generateRandom4Digit(): string
    {
        $maxAttempts = 100;
        for ($i = 0; $i < $maxAttempts; $i++) {
            $number = (string) random_int(1000, 9999);
            if (!static::where('number_master_ticketing', $number)->exists()) {
                return $number;
            }
        }
        // Fallback: gunakan timestamp jika collision
        return substr((string) (microtime(true) * 10000), -4);
    }

    /**
     * Generate number_master_ticketing dari sm_s_prefrensi.
     * Format: PREFIX/{tanggalbulantahun}/{seq}
     * - suffix dari DB (mis. "0000") menentukan panjang padding seq: 4 digit → 0001, 0002, ...
     * - Contoh: MTK/240226/0001 (suffix "0000" = 4 digit)
     */
    public static function generateFromPrefrensi(string $branchcode, string $tranidx): string
    {
        $pref = SmSPrefrensi::where('branchcode', $branchcode)
            ->where('tranidx', $tranidx)
            ->first();

        $prefix = $pref?->prefix ?? '';
        $suffix = $pref?->suffix ?? '';

        // Panjang padding dari suffix (mis. "0000" = 4 digit)
        $padLength = strlen($suffix) > 0 ? strlen($suffix) : 3;

        // DDMMYY - tahun 2 digit terakhir
        $datePart = date('d') . date('m') . substr(date('Y'), -2);

        // Sequence untuk hari ini (PREFIX/DDMMYY/xxx)
        $basePattern = $prefix . '/' . $datePart . '/';
        $lastToday = static::where('number_master_ticketing', 'like', $basePattern . '%')
            ->orderByDesc('number_master_ticketing')
            ->value('number_master_ticketing');

        $seq = 1;
        if ($lastToday) {
            $lastPart = substr($lastToday, strlen($basePattern));
            $numPart = preg_replace('/\D/', '', $lastPart);
            $seq = ($numPart !== '' ? (int) $numPart : 0) + 1;
        }

        $seqPadded = str_pad((string) $seq, $padLength, '0', STR_PAD_LEFT);
        return $basePattern . $seqPadded;
    }

    /**
     * Query dokumen/file yang terhubung dengan ticketing ini.
     */
    public function documents()
    {
        return LsMDocument::where('accountid', $this->branchcode)
            ->where('refno', 'like', $this->number_master_ticketing . '%')
            ->orderByDesc('datecreated');
    }
}
