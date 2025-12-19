<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;

class CallingRate extends Model  implements AuditableContract
{
    use HasFactory;
    use Auditable;
    protected $table = 'calling_rates';
    protected $primaryKey = 'calling_rate_id';
    protected $fillable = ['calling_rate_country_key','calling_rate_provider_key','calling_rate_peak','calling_rate_offpeak'];
    public $timestamps = false;

    public function country()
    {
        return $this->hasOne(Country::class,'country_id','calling_rate_country_key');
    }

    public function service_provider()
    {
        return $this->hasOne(ServiceProvider::class,'service_provider_id','calling_rate_provider_key');
    }
}
