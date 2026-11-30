<?php

namespace App\Models\Sales;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesOrder extends Model
{
    protected $table = 'sales_orders';
    protected $primaryKey = 'sales_order_id';
    protected $fillable = ['so_number','customer_id','quotation_id','created_by','salesperson_user_id','reference_number','sales_name_snapshot','sold_to_name_snapshot','sold_to_address_snapshot','ship_to_name_snapshot','ship_to_address_snapshot','contact_phone_snapshot','attention_snapshot','payment_terms_snapshot','order_date','delivery_date','shipment_method','peripheral_notes','subtotal','discount_amount','tax_rate','tax_amount','other_charges','total_amount','grand_total','status'];
    protected function casts(): array { return ['order_date'=>'date','delivery_date'=>'date','subtotal'=>'decimal:2','discount_amount'=>'decimal:2','tax_rate'=>'decimal:4','tax_amount'=>'decimal:2','other_charges'=>'decimal:2','total_amount'=>'decimal:2','grand_total'=>'decimal:2']; }
    public function quotation(): BelongsTo { return $this->belongsTo(Quotation::class, 'quotation_id', 'quotation_id'); }
    public function items(): HasMany { return $this->hasMany(SalesOrderItem::class, 'sales_order_id', 'sales_order_id'); }
}
