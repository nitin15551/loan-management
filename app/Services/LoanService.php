<?php

namespace App\Services;
use App\Repositories\Customer\CustomerRepositoryInterface;
use App\Repositories\Loan\LoanRepositoryInterface;

class LoanService{

    public function __construct(protected CustomerRepositoryInterface $customerRepository,protected LoanRepositoryInterface $loanRepository)
    {
        // Initialize any dependencies or configurations here
    }

    public function applyForLoan(array $data)
    {
       
        $customer = $this->customerRepository->getCustomerById($data['customer_id']);

        if (!$customer) {
            throw new \Exception('Customer not found');
        }

        if($data['loan_amount'] > ($customer->monthly_income * 10)){
            throw new \Exception('Loan amount exceeds customer salary 10 times');
        }

        $data['status'] = 'pending';

        $loan = $this->loanRepository->store($data);

        return $loan;
    }
}