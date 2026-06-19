<?php
namespace App\Repositories\Loan;
use App\Models\Loan;

class LoanRepository implements LoanRepositoryInterface
{
    public function getAllLoans($filters)
    {
        $query = Loan::query()->with('customer');
        
        // Dynamic Filtering & Search (Optimized for performance)
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('id', $search)
                  ->orWhereHas('customer', function($subQ) use ($search) {
                      $subQ->where('full_name', 'like', "%{$search}%")
                           ->orWhere('mobile_number', 'like', "%{$search}%");
                  });
            });
        }
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query->whereBetween('created_at', [$filters['start_date'], $filters['end_date']]);
        }

        $sortField = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortField, $sortOrder);

        $paginator = $query->paginate($filters['per_page'] ?? 10);

        return [
            'data' => $paginator->items(),
            'total' => $paginator->total(),
            'recordsFiltered' => $paginator->total(),
        ];
    }

    public function store($data){
       return Loan::create($data);
    }
    
}