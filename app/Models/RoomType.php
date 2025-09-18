<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'capacity',
        'rating',
        'is_popular',
        'includes_breakfast', // <-- DITAMBAHKAN DI SINI
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_popular' => 'boolean',
        'includes_breakfast' => 'boolean', // <-- DITAMBAHKAN DI SINI
        'price' => 'integer',
        'capacity' => 'integer',
        'rating' => 'integer',
    ];

    /**
     * Mendefinisikan relasi ke foto-foto kamar.
     */
    public function photos()
    {
        return $this->hasMany(RoomTypePhoto::class);
    }

    /**
     * Mendefinisikan relasi many-to-many ke fasilitas.
     */
    public function facilities()
    {
        return $this->belongsToMany(Facility::class);
    }

    /**
     * Mendefinisikan relasi ke pemesanan (booking).
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class, 'room_type_id');
    }
}