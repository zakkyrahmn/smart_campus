<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCertificateRequest;
use App\Models\Certificate;
use Illuminate\Support\Facades\Storage;

class CertificateController extends Controller
{
    public function index()
    {
        $certificates = auth()->user()->certificates()->latest()->get();
        return view('mahasiswa.certificates.index', compact('certificates'));
    }

    public function create()
    {
        $levels = Certificate::LEVELS;
        return view('mahasiswa.certificates.create', compact('levels'));
    }

    public function store(StoreCertificateRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('certificates', 'public');
        }

        auth()->user()->certificates()->create($data);

        return redirect()->route('mahasiswa.certificates.index')
            ->with('success', 'Sertifikat berhasil ditambahkan dan menunggu verifikasi admin.');
    }

    public function edit(Certificate $certificate)
    {
        abort_if($certificate->user_id !== auth()->id(), 403);
        abort_if($certificate->status === 'approved', 403, 'Sertifikat yang sudah disetujui tidak dapat diedit.');
        $levels = Certificate::LEVELS;
        return view('mahasiswa.certificates.edit', compact('certificate', 'levels'));
    }

    public function update(StoreCertificateRequest $request, Certificate $certificate)
    {
        abort_if($certificate->user_id !== auth()->id(), 403);
        abort_if($certificate->status === 'approved', 403);

        $data = $request->validated();

        if ($request->hasFile('file')) {
            if ($certificate->file) Storage::disk('public')->delete($certificate->file);
            $data['file'] = $request->file('file')->store('certificates', 'public');
        }

        $data['status'] = 'pending';
        $certificate->update($data);

        return redirect()->route('mahasiswa.certificates.index')
            ->with('success', 'Sertifikat berhasil diperbarui dan dikirim ulang untuk verifikasi.');
    }

    public function destroy(Certificate $certificate)
    {
        abort_if($certificate->user_id !== auth()->id(), 403);
        abort_if($certificate->status === 'approved', 403, 'Sertifikat yang sudah disetujui tidak dapat dihapus.');

        if ($certificate->file) Storage::disk('public')->delete($certificate->file);
        $certificate->delete();

        return back()->with('success', 'Sertifikat berhasil dihapus.');
    }
}
