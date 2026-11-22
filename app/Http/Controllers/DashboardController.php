<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $orders = Order::where('user_id', $user->id)
            ->with(['items', 'invoice'])
            ->latest()
            ->get();

        $invoices = Invoice::where('user_id', $user->id)
            ->with('order')
            ->latest()
            ->get();

        $totalSpent = $orders->sum('total_amount');

        return view('dashboard', compact('user', 'orders', 'invoices', 'totalSpent'));
    }

    public function orders()
    {
        $user = Auth::user();

        $orders = Order::where('user_id', $user->id)
            ->with(['items', 'invoice'])
            ->latest()
            ->get();

        return view('dashboard-orders', compact('user', 'orders'));
    }
}
