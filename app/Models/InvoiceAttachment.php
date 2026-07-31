<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceAttachment extends Model
{
    protected $fillable = [
        'file_name',
        'invoice_number',
        'uploaded_by',
        'invoice_id',
    ];
}
