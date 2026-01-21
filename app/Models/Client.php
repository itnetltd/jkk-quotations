<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    protected $fillable = [
        'name','contact_person','phone','email','address','notes'
    ];

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class);
    }
}
