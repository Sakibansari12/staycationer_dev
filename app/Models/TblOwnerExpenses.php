<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TblOwnerExpenses extends Model
{
    use HasFactory;
    protected $guarded = [];



   public function getUnitPropertyAttribute()
{
    if ($this->pType === 'unit') {
        return $this->unitRelationProperty;
    } elseif ($this->pType === 'multiunit') {
        return $this->multiunitRelationProperty;
    }

    return null;
}
   public function unitRelationProperty()
{
    return $this->belongsTo(TblHomeUnit::class, 'property_id');
}

public function multiunitRelationProperty()
{
    return $this->belongsTo(TblHomeMultiUnit::class, 'property_id');
}



/*  public function unitPropertyHome()
    {
        return $this->belongsTo(TblHome::class, 'home_id');
    } */

}