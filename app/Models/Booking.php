<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\RoomType;


class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'guest_id', 'room_id', 'check_in', 'check_out',
        'total_price', 'status', 'payment_status',
        'payment_proof', 'identitas','payment_detail_id',
    ];

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
    public function paymentDetail()
{
    return $this->belongsTo(PaymentDetail::class);
}
public function roomType()
{
    return $this->belongsTo(RoomType::class, 'room_type_id');
}
 public function getInvoiceUrlAttribute()
    {
        return route('bookings.invoice', $this->id);
    }

}
