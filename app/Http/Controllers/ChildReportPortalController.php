<?php

namespace App\Http\Controllers;

use App\Models\CareFormTemplate;
use App\Models\Laporan;
use App\Models\LaporanFoto;
use App\Models\LaporanSection;
use App\Models\ReportPeriod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ChildReportPortalController extends Controller
{
    /**
     * Dashboard utama santri / wali di portal anak asuh.
     */
    public function dashboard(Request $request): View
    {
        $user = Auth::user();
        $anak = $user->anakAsuh;

        if (! $anak) {
            return view('anak.unlinked', compact('user'));
        }

        $activePeriod = ReportPeriod::getActivePeriod();
        $currentLaporan = null;

        if ($activePeriod) {
            $template = $anak->tipe === 'A'
                ? CareFormTemplate::getActiveFor('A')
                : CareFormTemplate::getActiveFor('B');

            $currentLaporan = Laporan::firstOrCreate(
                [
                    'period_id' => $activePeriod->id,
                    'anak_asuh_id' => $anak->id,
                ],
                [
                    'template_id' => $template?->id,
                    'status' => 'belum_diisi',
                ]
            );

            // Update template_id jika sebelumnya null
            if (! $currentLaporan->template_id && $template) {
                $currentLaporan->update(['template_id' => $template->id]);
            }
        }

        // Sponsor / Donatur yang mendampingi
        $sponsorships = $anak->activeSponsorships()->with('donatur')->get();

        // Riwayat laporan masa lalu
        $historyLaporans = $anak->laporans()
            ->with(['period', 'fotos'])
            ->where(function ($query) use ($currentLaporan) {
                if ($currentLaporan) {
                    $query->where('id', '!=', $currentLaporan->id);
                }
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('anak.dashboard', compact(
            'anak',
            'activePeriod',
            'currentLaporan',
            'sponsorships',
            'historyLaporans'
        ));
    }

    /**
     * Tampilan Wizard Form Pelaporan Step-by-Step.
     */
    public function wizard(Request $request, Laporan $laporan): View|RedirectResponse
    {
        $this->authorizeLaporan($laporan);

        if ($laporan->status === 'disetujui') {
            return redirect()->route('anak.portal')
                ->with('info', 'Laporan untuk periode ini sudah disetujui dan terkunci.');
        }

        // Pastikan template terpasang
        if (! $laporan->template_id) {
            $template = $laporan->anakAsuh->tipe === 'A'
                ? CareFormTemplate::getActiveFor('A')
                : CareFormTemplate::getActiveFor('B');

            if ($template) {
                $laporan->update(['template_id' => $template->id]);
                $laporan->refresh();
            }
        }

        $laporan->load([
            'period',
            'anakAsuh',
            'template.sections.fields',
            'sections',
            'fotos',
        ]);

        // Map jawaban per section_id
        $answersBySection = [];
        foreach ($laporan->sections as $sec) {
            $answersBySection[$sec->section_id] = $sec->jawaban ?? [];
        }

        return view('anak.wizard', compact('laporan', 'answersBySection'));
    }

    /**
     * Simpan Draf (Auto-Save AJAX atau simpan parsial).
     */
    public function saveDraft(Request $request, Laporan $laporan): JsonResponse|RedirectResponse
    {
        $this->authorizeLaporan($laporan);

        if ($laporan->status === 'disetujui') {
            return response()->json(['success' => false, 'message' => 'Laporan sudah disetujui.'], 403);
        }

        // Update identitas pengisi jika ada
        if ($request->filled('pengisi_tipe')) {
            $laporan->pengisi_tipe = $request->input('pengisi_tipe');
        }
        if ($request->has('nama_pengisi')) {
            $laporan->nama_pengisi = $request->input('nama_pengisi');
        }
        if ($request->has('kontak_pengisi')) {
            $laporan->kontak_pengisi = $request->input('kontak_pengisi');
        }

        // Jika status masih belum_diisi, otomatis berubah ke draft
        if ($laporan->status === 'belum_diisi') {
            $laporan->status = 'draft';
        }
        $laporan->save();

        // Simpan jawaban formulir per section
        if ($request->has('sections') && is_array($request->input('sections'))) {
            foreach ($request->input('sections') as $sectionId => $jawaban) {
                $jawabanClean = is_array($jawaban) ? $jawaban : [];
                LaporanSection::updateOrCreate(
                    [
                        'laporan_id' => $laporan->id,
                        'section_id' => $sectionId,
                    ],
                    [
                        'jawaban' => $jawabanClean,
                    ]
                );
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Draf berhasil disimpan otomatis.',
                'saved_at' => now()->format('H:i:s'),
                'status' => $laporan->status,
            ]);
        }

        return back()->with('success', 'Draf berhasil disimpan.');
    }

    /**
     * Unggah Foto Dokumentasi Aktivitas.
     */
    public function uploadPhoto(Request $request, Laporan $laporan): JsonResponse
    {
        $this->authorizeLaporan($laporan);

        if ($laporan->status === 'disetujui') {
            return response()->json(['success' => false, 'message' => 'Laporan sudah disetujui.'], 403);
        }

        $request->validate([
            'foto' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        $path = $request->file('foto')->store("care_reports/fotos/{$laporan->id}", 'public');
        $urutan = $laporan->fotos()->count() + 1;

        $foto = $laporan->fotos()->create([
            'path' => $path,
            'caption' => $request->input('caption'),
            'urutan' => $urutan,
            'tampil_ke_donatur' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Foto kegiatan berhasil diunggah.',
            'foto' => [
                'id' => $foto->id,
                'url' => $foto->url,
                'caption' => $foto->caption,
                'urutan' => $foto->urutan,
            ],
        ]);
    }

    /**
     * Hapus Foto Dokumentasi.
     */
    public function deletePhoto(Request $request, Laporan $laporan, LaporanFoto $foto): JsonResponse
    {
        $this->authorizeLaporan($laporan);

        if ($foto->laporan_id !== $laporan->id) {
            abort(403);
        }

        if ($foto->path && Storage::disk('public')->exists($foto->path)) {
            Storage::disk('public')->delete($foto->path);
        }

        $foto->delete();

        return response()->json([
            'success' => true,
            'message' => 'Foto berhasil dihapus.',
        ]);
    }

    /**
     * Submit Laporan Akhir (Verifikasi & Kirim ke Pengurus).
     */
    public function submit(Request $request, Laporan $laporan): RedirectResponse
    {
        $this->authorizeLaporan($laporan);

        if ($laporan->status === 'disetujui') {
            return redirect()->route('anak.portal')
                ->with('info', 'Laporan sudah disetujui sebelumnya.');
        }

        $validated = $request->validate([
            'pengisi_tipe' => ['required', 'in:anak,wali,pembina'],
            'nama_pengisi' => ['nullable', 'string', 'max:100'],
            'kontak_pengisi' => ['nullable', 'string', 'max:50'],
        ]);

        // Simpan data pengisi
        $laporan->pengisi_tipe = $validated['pengisi_tipe'];
        $laporan->nama_pengisi = ($validated['nama_pengisi'] ?? null) ?: ($validated['pengisi_tipe'] === 'anak' ? $laporan->anakAsuh->nama : null);
        $laporan->kontak_pengisi = $validated['kontak_pengisi'] ?? null;

        // Simpan jawaban sections jika dikirim langsung via form submit
        if ($request->has('sections') && is_array($request->input('sections'))) {
            foreach ($request->input('sections') as $sectionId => $jawaban) {
                $jawabanClean = is_array($jawaban) ? $jawaban : [];
                LaporanSection::updateOrCreate(
                    [
                        'laporan_id' => $laporan->id,
                        'section_id' => $sectionId,
                    ],
                    [
                        'jawaban' => $jawabanClean,
                    ]
                );
            }
        }

        // Validasi minimal 1 foto kegiatan
        if ($laporan->fotos()->count() === 0) {
            return back()->withInput()->withErrors([
                'foto' => 'Mohon unggah minimal 1 foto kegiatan untuk laporan donatur.',
            ]);
        }

        // Set status diajukan & catat waktu
        $laporan->status = 'diajukan';
        $laporan->submitted_at = now();
        $laporan->save();

        return redirect()->route('anak.portal')
            ->with('success', 'Alhamdulillah! Laporan perkembangan berhasil dikirimkan ke pengurus LAZ GSC untuk ditinjau.');
    }

    /**
     * Helper otorisasi kepemilikan laporan.
     */
    protected function authorizeLaporan(Laporan $laporan): void
    {
        $user = Auth::user();
        if (! $user || ! $user->isAnakAsuh() || ! $user->anakAsuh || $laporan->anak_asuh_id !== $user->anakAsuh->id) {
            abort(403, 'Akses ditolak. Anda tidak berhak mengakses laporan ini.');
        }
    }
}
