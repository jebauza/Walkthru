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
