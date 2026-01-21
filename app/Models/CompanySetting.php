<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $fillable = [
        'company_name','phone','email','logo_path',
        'bank_name','bank_account_1','bank_account_2','swift_code',
        'default_vat_rate','default_prefix'
    ];

    public static function current(): self
    {
        return self::query()->firstOrCreate([]);
    }
}
