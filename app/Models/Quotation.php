<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quotation extends Model
{
    protected $fillable = [
        'client_id','number','prefix','date','to_label','attn','ref','currency',
        'vat_enabled','vat_rate','subtotal','vat_amount','grand_total','amount_in_words',
        'status','locked_at'
    ];

    protected $casts = [
        'date' => 'date',
        'vat_enabled' => 'boolean',
        'locked_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'vat_amount' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'vat_rate' => 'decimal:2',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class);
    }

    public function isLocked(): bool
    {
        return !is_null($this->locked_at);
    }
}
