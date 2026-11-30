<?php

namespace App\Models\Sales;

use Illuminate\Database\Eloquent\Model;

class SalesOrderItem extends Model
{
    protected $table = 'sales_order_items';
    protected $primaryKey = 'so_item_id';
    public $timestamps = false;
    protected $fillable = ['sales_order_id','product_id','item_kind_snapshot','product_code_snapshot','product_name_snapshot','unit_snapshot','quantity_ordered','quantity_delivered','unit_price','unit_cost_snapshot','discount_amount','subtotal'];
}
