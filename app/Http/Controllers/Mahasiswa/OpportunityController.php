<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use Illuminate\Http\Request;

class OpportunityController extends Controller
{
    public function index(Request $request)
    {
        $query = Opportunity::where('is_active', true);

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('organizer', 'like', "%{$search}%");
            });
        }

        $opportunities = $query->latest()->paginate(9)->withQueryString();
        $categories    = Opportunity::CATEGORY_LABELS;

        return view('mahasiswa.opportunities.index', compact('opportunities', 'categories'));
    }

    public function show(Opportunity $opportunity)
    {
        abort_if(! $opportunity->is_active, 404);
        return view('mahasiswa.opportunities.show', compact('opportunity'));
    }
}
