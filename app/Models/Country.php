<?php

namespace App\Models;

use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;

class Country extends Model implements AuditableContract
{
    use HasFactory;
    use Auditable;
    protected $table = 'countries';
    protected $primaryKey = 'country_id';
    protected $fillable = ['country_name','country_abbr','country_flag','country_tel_code','su_tel_prefix'];
    public $timestamps = false;
}
