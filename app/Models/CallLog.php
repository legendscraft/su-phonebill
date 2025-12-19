<?php

namespace App\Models;

use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;

class CallLog extends Model implements AuditableContract
{
    use Auditable;
    protected $table = 'call_logs';
    protected $primaryKey = 'log_id';
    protected $fillable = ['log_call_date','log_src_number',
        'log_dest_number','log_dest_channel','log_billsec',
        'log_account_code','log_unique_id','log_created'];
    public $timestamps = false;
}
