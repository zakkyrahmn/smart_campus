<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRewardRequest;
use App\Models\Reward;
use App\Models\RewardClaim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RewardController extends Controller
{
    public function index()
    {
        $rewards = Reward::withCount('claims')->latest()->paginate(12);
        $claims  = RewardClaim::with(['user.profile', 'reward'])
            ->where('status', 'pending')
            ->latest()->get();

        return view('admin.rewards.index', compact('rewards', 'claims'));
    }

    public function create()
    {
        return view('admin.rewards.create');
    }

    public function store(StoreRewardRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('rewards', 'public');
        }

        $data['is_active'] = $request->boolean('is_active', true);

        Reward::create($data);

        return redirect()->route('admin.rewards.index')
            ->with('success', 'Reward berhasil ditambahkan.');
    }

    public function edit(Reward $reward)
    {
        return view('admin.rewards.edit', compact('reward'));
    }

    public function update(StoreRewardRequest $request, Reward $reward)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($reward->image) {
                Storage::disk('public')->delete($reward->image);
            }
            $data['image'] = $request->file('image')->store('rewards', 'public');
        }

        $data['is_active'] = $request->boolean('is_active', true);

        $reward->update($data);

        return redirect()->route('admin.rewards.index')
            ->with('success', 'Reward berhasil diperbarui.');
    }

    public function destroy(Reward $reward)
    {
        if ($reward->image) {
            Storage::disk('public')->delete($reward->image);
        }
        $reward->delete();

        return back()->with('success', 'Reward berhasil dihapus.');
    }

    public function approveClaim(RewardClaim $claim)
    {
        $claim->update(['status' => 'approved', 'claimed_at' => now()]);
        return back()->with('success', 'Klaim reward disetujui.');
    }

    public function rejectClaim(RewardClaim $claim)
    {
        // Refund points
        \App\Models\Point::create([
            'user_id'     => $claim->user_id,
            'amount'      => $claim->points_spent,
            'type'        => 'credit',
            'source_type' => Reward::class,
            'source_id'   => $claim->reward_id,
            'description' => 'Refund poin: klaim reward ditolak - ' . $claim->reward->name,
            'awarded_by'  => auth()->id(),
        ]);

        // Restore stock
        $claim->reward->increment('stock');
        $claim->update(['status' => 'rejected']);

        return back()->with('success', 'Klaim reward ditolak dan poin dikembalikan.');
    }
}
