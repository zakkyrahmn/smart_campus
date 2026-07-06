<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSkillRequest;
use App\Http\Requests\UpdateSkillRequest;
use App\Models\Skill;
use Illuminate\Support\Facades\Storage;

class SkillController extends Controller
{
    public function index()
    {
        $skills = auth()->user()->skills()->latest()->get();
        return view('mahasiswa.skills.index', compact('skills'));
    }

    public function create()
    {
        $levels = Skill::LEVELS;
        return view('mahasiswa.skills.create', compact('levels'));
    }

    public function store(StoreSkillRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('proof')) {
            $data['proof'] = $request->file('proof')->store('skills', 'public');
        }

        auth()->user()->skills()->create($data);

        return redirect()->route('mahasiswa.skills.index')
            ->with('success', 'Skill berhasil ditambahkan dan menunggu verifikasi admin.');
    }

    public function edit(Skill $skill)
    {
        abort_if($skill->user_id !== auth()->id(), 403);
        abort_if($skill->status === 'approved', 403, 'Skill yang sudah disetujui tidak dapat diedit.');
        $levels = Skill::LEVELS;
        return view('mahasiswa.skills.edit', compact('skill', 'levels'));
    }

    public function update(UpdateSkillRequest $request, Skill $skill)
    {
        abort_if($skill->user_id !== auth()->id(), 403);
        abort_if($skill->status === 'approved', 403);

        $data = $request->validated();

        if ($request->hasFile('proof')) {
            if ($skill->proof) Storage::disk('public')->delete($skill->proof);
            $data['proof'] = $request->file('proof')->store('skills', 'public');
        }

        // Reset to pending on edit
        $data['status'] = 'pending';
        $skill->update($data);

        return redirect()->route('mahasiswa.skills.index')
            ->with('success', 'Skill berhasil diperbarui dan dikirim ulang untuk verifikasi.');
    }

    public function destroy(Skill $skill)
    {
        abort_if($skill->user_id !== auth()->id(), 403);
        abort_if($skill->status === 'approved', 403, 'Skill yang sudah disetujui tidak dapat dihapus.');

        if ($skill->proof) Storage::disk('public')->delete($skill->proof);
        $skill->delete();

        return back()->with('success', 'Skill berhasil dihapus.');
    }
}
