<?php

namespace App\Models;

use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;

class StaffPin extends Model  implements AuditableContract
{
    use HasFactory;
    use Auditable;
    protected $table = 'staff_pins';
    protected $primaryKey = 'staff_pin_id';
    protected $fillable = ['staff_key','staff_pin','staff_pin_active','staff_pin_last_update'];
    public $timestamps = false;
}
