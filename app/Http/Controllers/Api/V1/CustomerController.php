<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Repositories\Customer\CustomerRepositoryInterface;
use App\Http\Requests\Api\V1\StoreCustomerRequest;

class CustomerController extends Controller
{
    private $customerRepository;

    public function __construct(CustomerRepositoryInterface $customerRepository)
    {
        $this->customerRepository = $customerRepository;
    }

    public function index(){
        $data = $this->customerRepository->getAllCustomers();
        return response()->json([
            'success' => true,
            'message' => 'Customer List',
            'data' => $data
        ]);
    }

    public function show($id){

        $customer = $this->customerRepository->getCustomerById($id);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer not found',
            ], 404);
        }
        return response()->json([
            'success' => true,
            'message' => 'Customer Details',
            'data' => $customer
        ]);
    }

    public function store(StoreCustomerRequest $request){

        $validatedData = $request->validated();

        $customer = $this->customerRepository->createCustomer($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Customer created successfully',
            'data' => $customer
        ], 201);
    }

    public function update(StoreCustomerRequest $request, $id){

        $validatedData = $request->validated();

        $customer = $this->customerRepository->updateCustomer($id, $validatedData);

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Customer not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Customer updated successfully',
            'data' => $customer
        ]);
    }
}


