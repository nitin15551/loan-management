<?php

namespace App\Repositories\Customer;
use App\Models\Customer;

class CustomerRepository implements CustomerRepositoryInterface
{
    public function getAllCustomers()
    {
        return Customer::all();
    }

    public function getCustomerById($id)
    {
        return Customer::find($id);
    }

    public function createCustomer($validatedData)
    {
        return Customer::create($validatedData);
    }

    public function updateCustomer($id, $validatedData)
    {
        $customer = Customer::find($id);
        if ($customer) {
            $customer->update($validatedData);
            return $customer;
        }
        return null;
    }
}
