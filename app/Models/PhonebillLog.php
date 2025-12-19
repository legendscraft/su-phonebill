<?php

namespace App\Models;

use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;

class PhonebillLog extends Model  implements AuditableContract
{
    use HasFactory;
    use Auditable;
    protected $table = 'phonebill_logs';
    protected $primaryKey = 'phonebill_log_id';
    protected $fillable = ['phonebill_log_user','phonebill_log_calldate','phonebill_log_src','phonebill_log_dst','phonebill_log_provider','phonebill_log_duration','phonebill_log_cost','phonebill_log_account','phonebill_log_country','phonebill_log_departmet','phonebill_log_unique_id','phonebill_log_local_or_intl','log_created'];
    public $timestamps = false;

    public function user()
    {
        return $this->hasOne(User::class,'id','phonebill_log_user');
    }


    public function country()
    {
        return $this->hasOne(Country::class,'country_id','phonebill_log_country');
    }

    public function serviceprovider()
    {
        return $this->hasOne(ServiceProvider::class,'service_provider_id','phonebill_log_provider');
    }

    public function department()
    {
        return $this->hasOne(Department::class,'department_id','phonebill_log_departmet');
    }
}
