<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\ReceiptItem
 *
 * @property int $id
 * @property int $receipt_id
 * @property int $invoice_id
 * @property float $amount_paid
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \App\Models\Receipt $receipt
 * @property-read \App\Models\Invoice $invoice
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|ReceiptItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ReceiptItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ReceiptItem query()
 * @method static \Illuminate\Database\Eloquent\Builder|ReceiptItem whereAmountPaid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ReceiptItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ReceiptItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ReceiptItem whereInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ReceiptItem whereReceiptId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ReceiptItem whereUpdatedAt($value)
 * @method static \Database\Factories\ReceiptItemFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class ReceiptItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'receipt_id',
        'invoice_id',
        'amount_paid',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount_paid' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the receipt that owns the item.
     */
    public function receipt(): BelongsTo
    {
        return $this->belongsTo(Receipt::class);
    }

    /**
     * Get the invoice that owns the item.
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}