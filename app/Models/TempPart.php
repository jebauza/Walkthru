<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\TempPDetail;
use App\Models\Construction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TempPart extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'temp_parts';

    // Scope
    public function scopeFilterByAuthEmployee($query, User $u = null)
    {
        $user = $u ?? auth()->user();
        if ($user && $user->isAdministrator() == false) {
            $employee = $user->employee;
            $constructionIdsCanMakePart = $employee->constructionsCanMakePart->pluck('identificador');

            return $query->whereIn('construction_id', $constructionIdsCanMakePart);
        }

        return $query;
    }

    public function scopeFilterConstruction($query, $constructionId)
    {
        if ($constructionId) {
            return $query->where('construction_id', $constructionId);
        }

        return $query;
    }

    public function scopeFilterConstructions($query, $constructionIds = null)
    {
        if (is_array($constructionIds)) {
            return $query->whereIn('construction_id', $constructionIds);
        }

        return $query;
    }

    public function scopeFilterDateRange($query, Carbon $start = null, Carbon $end = null)
    {
        if ($start && $end) {
            return $query->whereDate('date', '>=', $start->toDateString())
                            ->whereDate('date', '<=', $end->toDateString());
        }

        return $query;
    }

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
