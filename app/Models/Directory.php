<?php

namespace App\Models;

use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable;

class Directory extends Model implements AuditableContract
{
    use HasFactory;
    use Auditable;
    protected $table = 'directories';
    protected $primaryKey = 'directory_id';
    protected $connection = 'mysql';
    protected $fillable = ['directory_name','directory_department_key','directory_extension'];
    public $timestamps = false;

    public function department()
    {
        return $this->belongsTo(Department::class,'directory_department_key','department_id');
    }
}
