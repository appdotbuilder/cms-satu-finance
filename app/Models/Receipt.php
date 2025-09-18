<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\Receipt
 *
 * @property int $id
 * @property int $student_id
 * @property \Illuminate\Support\Carbon $payment_date
 * @property float $total_amount
 * @property int $payment_fund_id
 * @property string $payment_method
 * @property string|null $reference_number
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \App\Models\Student $student
 * @property-read \App\Models\PaymentFund $paymentFund
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ReceiptItem> $items
 * @property-read int|null $items_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Receipt newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Receipt newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Receipt query()
 * @method static \Illuminate\Database\Eloquent\Builder|Receipt whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Receipt whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Receipt whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Receipt wherePaymentDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Receipt wherePaymentFundId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Receipt wherePaymentMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Receipt whereReferenceNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Receipt whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Receipt whereTotalAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Receipt whereUpdatedAt($value)
 * @method static \Database\Factories\ReceiptFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Receipt extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'student_id',
        'payment_date',
        'total_amount',
        'payment_fund_id',
        'payment_method',
        'reference_number',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'payment_date' => 'date',
        'total_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the student that owns the receipt.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the payment fund that owns the receipt.
     */
    public function paymentFund(): BelongsTo
    {
        return $this->belongsTo(PaymentFund::class);
    }

    /**
     * Get the items for the receipt.
     */
    public function items(): HasMany
    {
        return $this->hasMany(ReceiptItem::class);
    }
}