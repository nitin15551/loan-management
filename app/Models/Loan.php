<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Customer;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'loan_amount',
        'loan_type',
        'interest_rate',
        'loan_tenure_months',
        'status',
    ];


    public function customer(){
        return $this->belongsTo(Customer::class);
    }
}
