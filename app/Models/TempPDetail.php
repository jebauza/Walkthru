<?php

namespace App\Models;

use App\Models\TempPart;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TempPDetail extends Model
{
    use HasFactory;

    protected $table = 'temp_pdetails';

    protected $fillable = ['tpart_id','employee_id','employee_code','hours','comment'];

    protected $appends = ['intHours', 'floatHours'];

    // Attributes
    function getIntHoursAttribute()
    {
        return $this->hours ? intval(explode(':', $this->hours)[0]) : 0;
    }

    function getFloatHoursAttribute()
    {
        if ($this->hours) {
            list($hours, $minutes, $seconds) = explode(':', $this->hours);
            return floatval($hours . '.' . $minutes / 60 * 100);
        }

        return 0;
    }

    /**
     * Get the user that owns the TempPDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function temp_part()
    {
        return $this->belongsTo(TempPart::class, 'tpart_id', 'id');
    }

    /**
     * Get the user that owns the TempPDetail
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'identificador');
    }
}
