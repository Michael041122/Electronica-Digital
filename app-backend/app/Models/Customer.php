<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'tax_id',
        'address',
    ];

    public function quotations()
    {
        return $this->hasMany(Quotation::class);
    }
}
