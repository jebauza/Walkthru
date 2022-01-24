<?php

namespace App\Models;

use App\Models\TempPDetail;
use App\Models\Construction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TempPart extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'temp_parts';

    /**
     * Get all of the comments for the TempPart
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function temp_pdetails()
    {
        return $this->hasMany(TempPDetail::class, 'tpart_id', 'id');
    }

    /**
     * Get the user that owns the construction
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function construction()
    {
        return $this->belongsTo(Construction::class, 'construction_id', 'identificador');
    }
}
