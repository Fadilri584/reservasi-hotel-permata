<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'icon_svg', // <-- Diperbarui di sini
    ];

    /**
     * The room types that belong to the facility.
     */
    public function roomTypes()
    {
        return $this->belongsToMany(RoomType::class);
    }
}