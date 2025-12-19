<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;

class InvoiceRecipient extends Model  implements AuditableContract
{
    use Auditable;
    protected $fillable = ['department_id','user_id'];

    public function department()
    {
        return $this->belongsTo(Department::class,'department_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
