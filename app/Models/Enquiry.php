<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enquiry extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'arrival_date' => 'date',
        'dates_flexible' => 'boolean',
    ];

    public function suite(): BelongsTo
    {
        return $this->belongsTo(Suite::class);
    }
}