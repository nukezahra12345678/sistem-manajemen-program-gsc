<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\ProgramRequirement;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminProgramRequirementController extends Controller
{
    /**
     * Display a listing of requirements for a program.
     */
    public function index(Program $program): View
    {
        $requirements = $program->requirements()->get();

        return view('admin.programs.requirements.index', compact('program', 'requirements'));
    }

    /**
     * Store a newly created requirement in storage.
     */
    public function store(Request $request, Program $program): RedirectResponse
    {
        $validated = $request->validate([
            'nama_dokumen' => ['required', 'string', 'max:150'],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'wajib' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ], [
            'nama_dokumen.required' => 'Nama dokumen persyaratan wajib diisi.',
        ]);

        $maxUrutan = (int) $program->requirements()->max('urutan');

        $req = $program->requirements()->create([
            'nama_dokumen' => trim($validated['nama_dokumen']),
            'keterangan' => $validated['keterangan'] ?? null,
            'wajib' => $request->boolean('wajib', true),
            'urutan' => isset($validated['urutan']) && $validated['urutan'] !== '' ? (int)$validated['urutan'] : ($maxUrutan + 1),
        ]);

        ActivityLogger::log(
            aksi: 'tambah_persyaratan_program',
            subject: $program,
            deskripsi: "Menambahkan dokumen persyaratan '{$req->nama_dokumen}' pada program '{$program->nama}'",
            dataLama: null,
            dataBaru: $req->toArray()
        );

        return back()->with('success', "Persyaratan dokumen '{$req->nama_dokumen}' berhasil ditambahkan.");
    }

    /**
     * Update the specified requirement in storage.
     */
    public function update(Request $request, Program $program, ProgramRequirement $requirement): RedirectResponse
    {
        abort_if($requirement->program_id !== $program->id, 404);

        $oldData = $requirement->toArray();

        $validated = $request->validate([
            'nama_dokumen' => ['required', 'string', 'max:150'],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'wajib' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ], [
            'nama_dokumen.required' => 'Nama dokumen persyaratan wajib diisi.',
        ]);

        $requirement->update([
            'nama_dokumen' => trim($validated['nama_dokumen']),
            'keterangan' => $validated['keterangan'] ?? null,
            'wajib' => $request->boolean('wajib', false),
            'urutan' => (int) ($validated['urutan'] ?? $requirement->urutan),
        ]);

        ActivityLogger::log(
            aksi: 'ubah_persyaratan_program',
            subject: $program,
            deskripsi: "Memperbarui dokumen persyaratan '{$requirement->nama_dokumen}' pada program '{$program->nama}'",
            dataLama: $oldData,
            dataBaru: $requirement->fresh()->toArray()
        );

        return back()->with('success', "Perubahan persyaratan dokumen '{$requirement->nama_dokumen}' berhasil disimpan.");
    }

    /**
     * Remove the specified requirement from storage.
     */
    public function destroy(Program $program, ProgramRequirement $requirement): RedirectResponse
    {
        abort_if($requirement->program_id !== $program->id, 404);

        $oldData = $requirement->toArray();
        $name = $requirement->nama_dokumen;

        $requirement->delete();

        ActivityLogger::log(
            aksi: 'hapus_persyaratan_program',
            subject: $program,
            deskripsi: "Menghapus dokumen persyaratan '{$name}' dari program '{$program->nama}'",
            dataLama: $oldData,
            dataBaru: null
        );

        return back()->with('success', "Dokumen persyaratan '{$name}' berhasil dihapus.");
    }
}
