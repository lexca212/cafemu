<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CafeTable extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function qrLink(): string
    {
        return url(route('table.show', ['code' => $this->code], false));
    }
}
