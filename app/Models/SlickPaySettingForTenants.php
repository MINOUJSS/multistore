<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SlickPaySettingForTenants extends Model
{
    use HasFactory;

    protected $table = 'slick_pay_setting_for_tenants';

    protected $fillable = [
        'user_id',
        'public_key',
        'mode',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
