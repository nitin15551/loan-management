<?php

namespace App\Repositories\Customer;

interface CustomerRepositoryInterface
{
    public function getAllCustomers();

    public function getCustomerById($id);

    public function createCustomer($validatedData);

    public function updateCustomer($id, $validatedData);
}