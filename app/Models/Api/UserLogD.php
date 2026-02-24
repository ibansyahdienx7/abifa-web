<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserLogD extends Model
{
    use HasFactory;

    protected $table = 'user_log_d';
    protected $fillable = ['username', 'logincode', 'trancode', 'tranidx', 'accessdate', 'accesstype', 'is_error', 'description', 'ip_address', 'user_agent', 'created_at', 'updated_at'];

    public function user()
    {
        return $this->belongsTo(UserLogM::class, 'logincode');
    }
}
