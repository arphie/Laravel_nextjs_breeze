<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Property extends Model
{
    use HasUuids;

    protected $table = 'properties';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'address',
        'asset_type',
        'condition',
        'features',
        'financials',
        'owner_id'
    ];
    
    protected $keyType = 'string';
    public $incrementing = false;

    protected $casts = [
        'features' => 'array',
        'financials' => 'array',
    ];

    public function getRouteKeyName()
    {
        return 'id'; 
    }

}
