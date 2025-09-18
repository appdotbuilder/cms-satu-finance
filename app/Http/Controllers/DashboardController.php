<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Receipt;
use App\Models\Student;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isStudent() && $user->student) {
            return $this->renderStudentDashboard($user->student);
        }
        
        return $this->renderAdminDashboard();
    }

    /**
     * Display the admin dashboard.
     */
    protected function renderAdminDashboard()
    {
        $totalStudents = Student::count();
        $activeStudents = Student::active()->count();
        $totalOutstanding = Student::sum('balance');
        $thisMonthPayments = Receipt::whereRaw("strftime('%m', payment_date) = ?", [sprintf('%02d', now()->month)])
                                   ->whereRaw("strftime('%Y', payment_date) = ?", [now()->year])
                                   ->sum('total_amount');
        
        $recentPayments = Receipt::with(['student', 'paymentFund'])
                                ->latest('payment_date')
                                ->take(5)
                                ->get();
        
        $overdueInvoices = Invoice::with('student')
                                 ->overdue()
                                 ->take(5)
                                 ->get();

        $monthlyCollections = Receipt::selectRaw("strftime('%m', payment_date) as month, strftime('%Y', payment_date) as year, SUM(total_amount) as total")
                                    ->whereRaw("strftime('%Y', payment_date) = ?", [now()->year])
                                    ->groupByRaw("strftime('%m', payment_date), strftime('%Y', payment_date)")
                                    ->orderByRaw("strftime('%m', payment_date)")
                                    ->get()
                                    ->map(function ($item) {
                                        return [
                                            'month' => date('M', mktime(0, 0, 0, (int)$item->getAttribute('month'), 1)),
                                            'total' => (float)$item->getAttribute('total')
                                        ];
                                    });

        return Inertia::render('dashboard', [
            'stats' => [
                'totalStudents' => $totalStudents,
                'activeStudents' => $activeStudents,
                'totalOutstanding' => $totalOutstanding,
                'thisMonthPayments' => $thisMonthPayments,
            ],
            'recentPayments' => $recentPayments,
            'overdueInvoices' => $overdueInvoices,
            'monthlyCollections' => $monthlyCollections,
        ]);
    }

    /**
     * Display the student dashboard.
     */
    protected function renderStudentDashboard($student)
    {
        $pendingInvoices = $student->invoices()
                                  ->whereIn('status', ['pending', 'partial', 'overdue'])
                                  ->with('items.feeType')
                                  ->latest('invoice_date')
                                  ->get();
        
        $recentPayments = $student->receipts()
                                 ->with('paymentFund')
                                 ->latest('payment_date')
                                 ->take(5)
                                 ->get();

        return Inertia::render('dashboard', [
            'student' => $student,
            'pendingInvoices' => $pendingInvoices,
            'recentPayments' => $recentPayments,
            'balance' => $student->balance,
        ]);
    }
}