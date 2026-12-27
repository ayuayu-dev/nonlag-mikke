<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Building extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'prefecture',
        'city',
        'address_line',
        'latitude',
        'longitude',
        'status',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'verified_at' => 'datetime',
        ];
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'verified_by');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * 指定した緯度・経度から半径 $radiusKm km 以内の建物を距離の近い順で取得する
     */
    public function scopeNearby(
        Builder $query,
        float $lat,
        float $lng,
        float $radiusKm = 3.0
    ): Builder {
        $radiusMeters = $radiusKm * 1000;

        return $query
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->select('buildings.*')
            ->selectRaw(
                'ST_Distance_Sphere(POINT(longitude, latitude), POINT(?, ?)) AS distance_meters',
                [$lng, $lat]
            )
            ->havingRaw('distance_meters <= ?', [$radiusMeters])
            ->orderBy('distance_meters', 'asc');
    }
}