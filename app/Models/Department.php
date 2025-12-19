<?php

namespace App\Models;

use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;

class Department extends Model implements AuditableContract
{
    use HasFactory;
    use Auditable;
    protected $table = 'departments';
    protected $primaryKey = 'department_id';
    protected $fillable = ['department_short_name','department_name','department_kuali_chart_account_code','department_kuali_account','department_kuali_object_code'];
    public $timestamps = false;

    public static function getDepartmentByShortName($value)
    {
        return Department::where('department_short_name',$value)->first();
    }
}
