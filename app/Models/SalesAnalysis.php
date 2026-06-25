<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesAnalysis extends Model
{
    protected $table = 'sales_analysis';

    protected $fillable = [
        'order_id', 'source', 'original_filename', 'file_path',
        'resultado_json', 'extraccion_json',
        'analisis_json', 'insights_json', 'status',
        'error_message', 'extracted_at',
    ];

    protected $casts = [
        'resultado_json'  => 'array',
        'extraccion_json' => 'array',
        'analisis_json'   => 'array',
        'insights_json'   => 'array',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
