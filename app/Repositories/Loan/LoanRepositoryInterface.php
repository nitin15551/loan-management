<?php

namespace App\Repositories\Loan;

interface LoanRepositoryInterface
{
    public function getAllLoans($filters);

    public function store($data);
}