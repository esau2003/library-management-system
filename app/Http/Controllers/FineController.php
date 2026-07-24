<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Fine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FineController extends Controller
{
    public function index(Request $request)
    {
        $query = Fine::with(['user', 'borrowing.bookCopy.book']);

        if ($request->input('status') === 'unpaid') {
            $query->where('paid', false);
        } elseif ($request->input('status') === 'paid') {
            $query->where('paid', true);
        }

        $fines = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        $totalOutstanding = Fine::where('paid', false)->sum('amount');

        return view('fines.index', compact('fines', 'totalOutstanding'));
    }

    public function markPaid(Fine $fine)
    {
        $fine->update(['paid' => true, 'paid_at' => now()]);
        ActivityLog::record(Auth::id(), 'fine.paid', 'Fine of UGX ' . number_format($fine->amount) . ' settled for ' . $fine->user->name . '.');
        return back()->with('status', 'Fine marked as paid.');
    }
}
