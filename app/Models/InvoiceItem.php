<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id','name','quantity','unit','unit_price_netto',
        'vat_rate','value_netto','value_vat','value_brutto'
    ];
    public function invoice() { return $this->belongsTo(Invoice::class); }
}
