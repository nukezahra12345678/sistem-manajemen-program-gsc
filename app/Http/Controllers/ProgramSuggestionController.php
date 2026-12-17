<?php

namespace App\Http\Controllers;

use App\Models\ProgramSuggestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramSuggestionController extends Controller
{
    /**
     * Store public program suggestion from website visitors.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'nullable|string|max:100',
            'kontak' => 'nullable|string|max:100',
            'kategori' => 'nullable|string|max:50',
            'judul_program' => 'required|string|min:3|max:200',
            'alasan' => 'required|string|min:5|max:2500',
        ], [
            'judul_program.required' => 'Mohon tuliskan usulan nama atau ide program Anda.',
            'judul_program.min' => 'Usulan nama program minimal 3 karakter.',
            'alasan.required' => 'Mohon tuliskan sedikit penjelasan tentang program yang Anda usulkan.',
            'alasan.min' => 'Uraian alasan minimal 5 karakter.',
        ]);

        ProgramSuggestion::create([
            'nama' => $validated['nama'] ?: null,
            'kontak' => $validated['kontak'] ?: null,
            'kategori' => !empty($validated['kategori']) ? $validated['kategori'] : 'Usulan Umum',
            'judul_program' => $validated['judul_program'],
            'alasan' => $validated['alasan'],
            'status' => 'baru',
            'ip_address' => $request->ip(),
        ]);

        return redirect()->to(url()->previous() . '#kotak-saran')->with('saran_success', 'Jazakallah khair! Usulan program kebaikan Anda telah kami terima dan akan dipelajari oleh tim program LAZ GSC.');
    }

    /**
     * Admin: Display list of all incoming program suggestions.
     */
    public function adminIndex(Request $request): View
    {
        $query = ProgramSuggestion::latest();

        $search = $request->input('q', $request->input('search'));
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('judul_program', 'like', "%{$search}%")
                  ->orWhere('alasan', 'like', "%{$search}%")
                  ->orWhere('nama', 'like', "%{$search}%")
                  ->orWhere('kontak', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $suggestions = $query->paginate(7)->withQueryString();

        $counts = [
            'total' => ProgramSuggestion::count(),
            'baru' => ProgramSuggestion::where('status', 'baru')->count(),
            'ditinjau' => ProgramSuggestion::where('status', 'ditinjau')->count(),
            'dipertimbangkan' => ProgramSuggestion::where('status', 'dipertimbangkan')->count(),
            'diarsipkan' => ProgramSuggestion::where('status', 'diarsipkan')->count(),
        ];
        $stats = $counts;

        return view('admin.suggestions.index', compact('suggestions', 'counts', 'stats'));
    }

    /**
     * Admin: Update suggestion status and internal admin note.
     */
    public function updateStatus(Request $request, ProgramSuggestion $suggestion): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:baru,ditinjau,dipertimbangkan,diarsipkan',
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        $suggestion->update($validated);

        return back()->with('success', "Status usulan '{$suggestion->judul_program}' berhasil diperbarui menjadi " . ucfirst($validated['status']) . '.');
    }

    /**
     * Admin: Delete suggestion.
     */
    public function destroy(ProgramSuggestion $suggestion): RedirectResponse
    {
        $title = $suggestion->judul_program;
        $suggestion->delete();

        return back()->with('success', "Usulan program '{$title}' berhasil dihapus.");
    }
}
