<?php

namespace App\Models;

use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;

class ServiceProvider extends Model implements AuditableContract
{
    use HasFactory;
    use Auditable;
    protected $table = 'service_providers';
    protected $primaryKey = 'service_provider_id';
    protected $fillable = ['service_provider_name','service_provider_channel','service_provider_icon','service_provider_peak_start','service_provider_peak_end','service_provider_offpeak_start','service_provider_offpeak_end','service_provider_vat','service_provider_excise'];
    public $timestamps = false;
}
