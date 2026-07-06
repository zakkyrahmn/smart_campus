<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePortfolioRequest;
use App\Models\Portfolio;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = auth()->user()->portfolios()->latest()->get();
        return view('mahasiswa.portfolios.index', compact('portfolios'));
    }

    public function create()
    {
        $categories = Portfolio::CATEGORIES;
        return view('mahasiswa.portfolios.create', compact('categories'));
    }

    public function store(StorePortfolioRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('screenshot')) {
            $data['screenshot'] = $request->file('screenshot')->store('portfolios', 'public');
        }

        auth()->user()->portfolios()->create($data);

        return redirect()->route('mahasiswa.portfolios.index')
            ->with('success', 'Portfolio berhasil ditambahkan dan menunggu verifikasi admin.');
    }

    public function edit(Portfolio $portfolio)
    {
        abort_if($portfolio->user_id !== auth()->id(), 403);
        abort_if($portfolio->status === 'approved', 403, 'Portfolio yang sudah disetujui tidak dapat diedit.');
        $categories = Portfolio::CATEGORIES;
        return view('mahasiswa.portfolios.edit', compact('portfolio', 'categories'));
    }

    public function update(StorePortfolioRequest $request, Portfolio $portfolio)
    {
        abort_if($portfolio->user_id !== auth()->id(), 403);
        abort_if($portfolio->status === 'approved', 403);

        $data = $request->validated();

        if ($request->hasFile('screenshot')) {
            if ($portfolio->screenshot) Storage::disk('public')->delete($portfolio->screenshot);
            $data['screenshot'] = $request->file('screenshot')->store('portfolios', 'public');
        }

        $data['status'] = 'pending';
        $portfolio->update($data);

        return redirect()->route('mahasiswa.portfolios.index')
            ->with('success', 'Portfolio berhasil diperbarui dan dikirim ulang untuk verifikasi.');
    }

    public function destroy(Portfolio $portfolio)
    {
        abort_if($portfolio->user_id !== auth()->id(), 403);
        abort_if($portfolio->status === 'approved', 403);

        if ($portfolio->screenshot) Storage::disk('public')->delete($portfolio->screenshot);
        $portfolio->delete();

        return back()->with('success', 'Portfolio berhasil dihapus.');
    }
}
