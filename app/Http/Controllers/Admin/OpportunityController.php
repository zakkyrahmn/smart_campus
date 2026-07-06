<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOpportunityRequest;
use App\Models\Opportunity;

class OpportunityController extends Controller
{
    public function index()
    {
        $opportunities = Opportunity::latest()->paginate(12);
        return view('admin.opportunities.index', compact('opportunities'));
    }

    public function create()
    {
        $categories = Opportunity::CATEGORY_LABELS;
        return view('admin.opportunities.create', compact('categories'));
    }

    public function store(StoreOpportunityRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        Opportunity::create($data);

        return redirect()->route('admin.opportunities.index')
            ->with('success', 'Opportunity berhasil ditambahkan.');
    }

    public function edit(Opportunity $opportunity)
    {
        $categories = Opportunity::CATEGORY_LABELS;
        return view('admin.opportunities.edit', compact('opportunity', 'categories'));
    }

    public function update(StoreOpportunityRequest $request, Opportunity $opportunity)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $opportunity->update($data);

        return redirect()->route('admin.opportunities.index')
            ->with('success', 'Opportunity berhasil diperbarui.');
    }

    public function destroy(Opportunity $opportunity)
    {
        $opportunity->delete();
        return back()->with('success', 'Opportunity berhasil dihapus.');
    }
}
