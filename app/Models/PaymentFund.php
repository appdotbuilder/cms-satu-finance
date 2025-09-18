<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\PaymentFund
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Receipt> $receipts
 * @property-read int|null $receipts_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentFund newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentFund newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentFund query()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentFund whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentFund whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentFund whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentFund whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentFund whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentFund whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentFund active()
 * @method static \Database\Factories\PaymentFundFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class PaymentFund extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the receipts for the payment fund.
     */
    public function receipts(): HasMany
    {
        return $this->hasMany(Receipt::class);
    }

    /**
     * Scope a query to only include active payment funds.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}