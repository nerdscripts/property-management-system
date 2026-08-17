<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lease extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    protected $fillable = ['tenant_id','unit_id','start_date','end_date','rent','deposit','status','meta'];

    protected $casts = ['meta' => 'array','start_date' => 'date','end_date' => 'date'];

    protected static $logName = 'lease';
    protected static $logAttributes = ['tenant_id','unit_id','start_date','end_date','rent','deposit','status'];
    protected static $logOnlyDirty = true;

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
