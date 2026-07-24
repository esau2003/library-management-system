<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'member');

        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('member_code', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
            });
        }

        $members = $query->withCount(['borrowings', 'fines'])->orderBy('name')->paginate(15)->withQueryString();

        return view('members.index', compact('members'));
    }

    public function show(User $member)
    {
        $member->load(['borrowings.bookCopy.book', 'fines', 'reservations.book']);
        return view('members.show', compact('member'));
    }

    public function toggleSuspend(User $member)
    {
        $member->update(['is_suspended' => !$member->is_suspended]);
        return back()->with('status', $member->is_suspended ? 'Membership suspended.' : 'Membership reinstated.');
    }
}
