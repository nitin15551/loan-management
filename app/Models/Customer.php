<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Loan;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'mobile_number',
        'email',
        'pan_number',
        'aadhar_number',
        'monthly_income'
    ];

    public function loan(){
        return $this->hasMany(Loan::class);
    }
}
