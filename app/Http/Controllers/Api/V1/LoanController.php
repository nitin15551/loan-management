<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\LoanRequest;
use App\Repositories\Loan\LoanRepositoryInterface;
use App\Services\LoanService;
use Illuminate\Http\Request;

class LoanController extends Controller
{

    protected $loanService;
    protected $loanRepository;

    public function __construct(LoanService $loanService, LoanRepositoryInterface $loanRepository)
    {
        $this->loanService = $loanService;
        $this->loanRepository = $loanRepository;
    }

    public function index(Request $request)
    {
        $filters = $request->all();
        $loans = $this->loanRepository->getAllLoans($filters);

        return response()->json([
            'success' => true,
            'message' => 'Loan List',
            'data' => $loans
        ],200);
    }

    public function store(LoanRequest $request)
    {
        $validatedData = $request->validated();

        $loan = $this->loanService->applyForLoan($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Loan created successfully',
            'data' => $loan
        ], 201);
    }
}
