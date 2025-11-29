<?php

namespace App\Models;
use App\Models\Order_Item;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\softdeletes;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'customer_name',
        'customer_phone',
        'total_amount',
        'status',
    ];

        public function orderItems()
    {
        return $this->hasMany(Order_Item::class);
    }

public function scopepaid(Builder $query)
{
    return $query->where('status', 'paid');
}
public function scopethisweek(Builder $query)
{
    return $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
}
public function scopesearch(Builder $query, array $fillters){
if(isset($filters['name'])){
    $query->where('customer-name','like','%'.$fillters['name'].'%');
}
if(isset($filters['phone'])){
    $query->where('customer_phone','like','%'.$fillters['phone'].'%');

}
if(isset($filters['status'])){
    $query->where('status',$fillters['status']);
}
if(isset($filters['min_amount'])){
    $query->where('total_amount','>=',$fillters['min_amount']);
}
if(isset($filters['max_amount'])){
    $query->where('total_amount','<=',$fillters['max_amount']);
}
return $query;
}
}
