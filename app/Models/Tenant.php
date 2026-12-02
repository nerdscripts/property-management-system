<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    protected $fillable = ['first_name','last_name','email','phone','ssn','meta'];

    protected $casts = [
        'meta' => 'array',
        'ssn' => 'encrypted',
    ];

    protected static $logName = 'tenant';
    protected static $logAttributes = ['first_name','last_name','email','phone'];
    protected static $logOnlyDirty = true;

    public function leases()
    {
        return $this->hasMany(Lease::class);
    }
}
