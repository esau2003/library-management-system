<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\EResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EResourceController extends Controller
{
    public function index(Request $request)
    {
        $query = EResource::with('category');

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        if ($search = $request->input('q')) {
            $query->where('title', 'like', "%{$search}%");
        }

        $user = Auth::user();
        $query->where(function ($q) use ($user) {
            $q->where('access_level', 'all');
            if ($user->faculty) $q->orWhere('access_level', 'faculty_only');
            if ($user->isStaff()) $q->orWhere('access_level', 'staff_only')->orWhere('access_level', 'members_only');
            if (!$user->isStaff()) $q->orWhere('access_level', 'members_only');
        });

        $resources = $query->orderByDesc('created_at')->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('eresources.index', compact('resources', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('eresources.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:ebook,journal,past_paper,thesis'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'access_level' => ['required', 'in:all,members_only,faculty_only,staff_only'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:20480'],
        ]);

        $path = $request->file('file')->store('e-resources', 'public');

        EResource::create([
            'title' => $validated['title'],
            'type' => $validated['type'],
            'category_id' => $validated['category_id'] ?? null,
            'access_level' => $validated['access_level'],
            'file_path' => $path,
            'uploaded_by' => Auth::id(),
        ]);

        return redirect()->route('eresources.index')->with('status', 'Digital resource uploaded.');
    }

    public function download(EResource $eresource)
    {
        $eresource->increment('downloads_count');
        return Storage::disk('public')->download($eresource->file_path, $eresource->title . '.pdf');
    }
}
