<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomTypePhoto extends Model
{
    protected $fillable = ['room_type_id', 'photo_path'];

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }
}

