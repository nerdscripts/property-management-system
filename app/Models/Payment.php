<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Payment extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = ['lease_id','amount','method','external_reference','paid_at','meta'];

    protected $casts = ['meta' => 'array','paid_at' => 'date'];

    protected static $logName = 'payment';
    protected static $logAttributes = ['lease_id','amount','method','external_reference','paid_at'];
    protected static $logOnlyDirty = true;

    public function lease()
    {
        return $this->belongsTo(Lease::class);
    }
}
