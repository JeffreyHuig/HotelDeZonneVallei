<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Boeking extends Model
{
    /** @use HasFactory<\Database\Factories\BoekingFactory> */
    use HasFactory;

    public function user(): HasOne
    {
        return $this->hasOne(User::class, "user_id", "id");
    }

    public function hotelkamer(): HasOne
    {
        return $this->hasOne(Hotelkamer::class, "kamernummer", "id");
    }
}
