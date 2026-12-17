<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminProgramController extends Controller
{
    /**
     * Display a listing of programs with search and filtering.
     */
    public function index(Request $request): View
    {
        $query = Program::withTrashed()
            ->withCount(['requirements', 'formFields', 'applications'])
            ->orderBy('urutan')
            ->orderBy('id');

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($sub) use ($keyword) {
                $sub->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('kode', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'buka') {
                $query->whereNull('deleted_at')->where('status_buka', true);
            } elseif ($request->status === 'tutup') {
                $query->whereNull('deleted_at')->where('status_buka', false);
            } elseif ($request->status === 'nonaktif') {
                $query->onlyTrashed();
            }
        }

        if ($request->filled('jenis') && in_array($request->jenis, ['bantuan', 'kegiatan'])) {
            $query->where('jenis', $request->jenis);
        }

        $programs = $query->paginate(7)->withQueryString();

        return view('admin.programs.index', compact('programs'));
    }

    /**
     * Show the form for creating a new program.
     */
    public function create(): View
    {
        return view('admin.programs.create');
    }

    /**
     * Store a newly created program in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:5', 'alpha_num', 'uppercase', 'unique:programs,kode'],
            'nama' => ['required', 'string', 'max:150'],
            'jenis' => ['required', Rule::in(['bantuan', 'kegiatan'])],
            'deskripsi' => ['required', 'string'],
            'info_jadwal' => ['nullable', 'string'],
            'status_buka' => ['nullable', 'boolean'],
            'periode_buka' => ['nullable', 'date'],
            'periode_tutup' => ['nullable', 'date', 'after_or_equal:periode_buka'],
            'survei_wajib' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ], [
            'kode.required' => 'Kode program wajib diisi.',
            'kode.unique' => 'Kode program sudah digunakan.',
            'kode.max' => 'Kode program maksimal 5 karakter.',
            'nama.required' => 'Nama program wajib diisi.',
            'periode_tutup.after_or_equal' => 'Periode tutup harus sama dengan atau setelah periode buka.',
        ]);

        // Generate unique slug from nama
        $baseSlug = Str::slug($validated['nama']);
        $slug = $baseSlug;
        $counter = 1;
        while (Program::withTrashed()->where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $program = Program::create([
            'kode' => strtoupper(trim($validated['kode'])),
            'nama' => trim($validated['nama']),
            'slug' => $slug,
            'jenis' => $validated['jenis'],
            'deskripsi' => $validated['deskripsi'],
            'info_jadwal' => $validated['info_jadwal'] ?? null,
            'status_buka' => $request->boolean('status_buka', true),
            'periode_buka' => $validated['periode_buka'] ?? null,
            'periode_tutup' => $validated['periode_tutup'] ?? null,
            'survei_wajib' => $request->boolean('survei_wajib', false),
            'urutan' => (int) ($validated['urutan'] ?? 0),
        ]);

        ActivityLogger::log(
            aksi: 'tambah_program',
            subject: $program,
            deskripsi: "Menambahkan program baru '{$program->nama}' ({$program->kode})",
            dataLama: null,
            dataBaru: $program->toArray()
        );

        return redirect()->route('admin.programs.index')
            ->with('success', "Program '{$program->nama}' berhasil ditambahkan.");
    }

    /**
     * Show the form for editing the specified program.
     */
    public function edit(Program $program): View
    {
        return view('admin.programs.edit', compact('program'));
    }

    /**
     * Update the specified program in storage.
     */
    public function update(Request $request, Program $program): RedirectResponse
    {
        $oldData = $program->toArray();

        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:5', 'alpha_num', 'uppercase', Rule::unique('programs', 'kode')->ignore($program->id)],
            'nama' => ['required', 'string', 'max:150'],
            'jenis' => ['required', Rule::in(['bantuan', 'kegiatan'])],
            'deskripsi' => ['required', 'string'],
            'info_jadwal' => ['nullable', 'string'],
            'status_buka' => ['nullable', 'boolean'],
            'periode_buka' => ['nullable', 'date'],
            'periode_tutup' => ['nullable', 'date', 'after_or_equal:periode_buka'],
            'survei_wajib' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:0'],
        ], [
            'kode.required' => 'Kode program wajib diisi.',
            'kode.unique' => 'Kode program sudah digunakan.',
            'nama.required' => 'Nama program wajib diisi.',
            'periode_tutup.after_or_equal' => 'Periode tutup harus sama dengan atau setelah periode buka.',
        ]);

        // Regenerate slug if name changed
        $slug = $program->slug;
        if ($validated['nama'] !== $program->nama) {
            $baseSlug = Str::slug($validated['nama']);
            $slug = $baseSlug;
            $counter = 1;
            while (Program::withTrashed()->where('slug', $slug)->where('id', '!=', $program->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
        }

        $program->update([
            'kode' => strtoupper(trim($validated['kode'])),
            'nama' => trim($validated['nama']),
            'slug' => $slug,
            'jenis' => $validated['jenis'],
            'deskripsi' => $validated['deskripsi'],
            'info_jadwal' => $validated['info_jadwal'] ?? null,
            'status_buka' => $request->boolean('status_buka', false),
            'periode_buka' => $validated['periode_buka'] ?? null,
            'periode_tutup' => $validated['periode_tutup'] ?? null,
            'survei_wajib' => $request->boolean('survei_wajib', false),
            'urutan' => (int) ($validated['urutan'] ?? 0),
        ]);

        ActivityLogger::log(
            aksi: 'ubah_program',
            subject: $program,
            deskripsi: "Memperbarui data program '{$program->nama}'",
            dataLama: $oldData,
            dataBaru: $program->fresh()->toArray()
        );

        return redirect()->route('admin.programs.index')
            ->with('success', "Perubahan program '{$program->nama}' berhasil disimpan.");
    }

    /**
     * Toggle program open/closed status.
     */
    public function toggleStatus(Program $program): RedirectResponse
    {
        $oldData = $program->toArray();
        $newStatus = ! $program->status_buka;
        $program->update(['status_buka' => $newStatus]);

        ActivityLogger::log(
            aksi: $newStatus ? 'buka_program' : 'tutup_program',
            subject: $program,
            deskripsi: ($newStatus ? 'Membuka' : 'Menutup') . " pendaftaran program '{$program->nama}'",
            dataLama: $oldData,
            dataBaru: $program->fresh()->toArray()
        );

        $statusLabel = $newStatus ? 'dibuka' : 'ditutup';
        return back()->with('success', "Status pendaftaran program '{$program->nama}' berhasil {$statusLabel}.");
    }

    /**
     * Soft delete / deactive the program.
     */
    public function destroy(Program $program): RedirectResponse
    {
        $oldData = $program->toArray();
        $programName = $program->nama;

        $program->delete();

        ActivityLogger::log(
            aksi: 'nonaktifkan_program',
            subject: $program,
            deskripsi: "Menonaktifkan program '{$programName}'",
            dataLama: $oldData,
            dataBaru: null
        );

        return redirect()->route('admin.programs.index')
            ->with('success', "Program '{$programName}' berhasil dinonaktifkan.");
    }

    /**
     * Restore soft deleted program.
     */
    public function restore(int $id): RedirectResponse
    {
        $program = Program::onlyTrashed()->findOrFail($id);
        $program->restore();

        ActivityLogger::log(
            aksi: 'aktifkan_kembali_program',
            subject: $program,
            deskripsi: "Mengaktifkan kembali program '{$program->nama}'",
            dataLama: null,
            dataBaru: $program->toArray()
        );

        return redirect()->route('admin.programs.index')
            ->with('success', "Program '{$program->nama}' berhasil diaktifkan kembali.");
    }
}
