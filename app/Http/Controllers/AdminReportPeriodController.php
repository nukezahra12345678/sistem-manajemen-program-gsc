<?php

namespace App\Http\Controllers;

use App\Models\AnakAsuh;
use App\Models\Laporan;
use App\Models\ReportPeriod;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminReportPeriodController extends Controller
{
    /**
     * Tampilkan daftar seluruh periode pelaporan bulanan.
     */
    public function index(Request $request): View
    {
        $periods = ReportPeriod::withCount([
            'laporans',
            'laporans as belum_diisi_count' => fn ($q) => $q->where('status', 'belum_diisi'),
            'laporans as draft_count' => fn ($q) => $q->where('status', 'draft'),
            'laporans as diajukan_count' => fn ($q) => $q->where('status', 'diajukan'),
            'laporans as perlu_revisi_count' => fn ($q) => $q->where('status', 'perlu_revisi'),
            'laporans as disetujui_count' => fn ($q) => $q->where('status', 'disetujui'),
        ])
        ->orderBy('tahun', 'desc')
        ->orderBy('bulan', 'desc')
        ->paginate(7)->withQueryString();

        $activePeriod = ReportPeriod::getActivePeriod();

        $stats = [
            'total_periods' => ReportPeriod::count(),
            'active_period_name' => $activePeriod?->nama ?? 'Tidak Ada',
            'active_children_count' => AnakAsuh::where('status', 'aktif')->count(),
            'total_laporans' => Laporan::count(),
            'menunggu_review' => Laporan::where('status', 'diajukan')->count(),
        ];

        return view('admin.report_periods.index', compact('periods', 'activePeriod', 'stats'));
    }

    /**
     * Form buka periode pelaporan baru.
     */
    public function create(): View
    {
        $now = Carbon::now();
        $defaultBulan = $now->month;
        $defaultTahun = $now->year;
        $defaultNama = $now->translatedFormat('F Y');
        $defaultBuka = $now->copy()->startOfMonth()->format('Y-m-d');
        $defaultTutup = $now->copy()->endOfMonth()->format('Y-m-d');

        return view('admin.report_periods.create', compact(
            'defaultBulan',
            'defaultTahun',
            'defaultNama',
            'defaultBuka',
            'defaultTutup'
        ));
    }

    /**
     * Simpan periode pelaporan baru dan otomatis generate slot laporan anak.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'min:2020', 'max:2050'],
            'tgl_buka' => ['required', 'date'],
            'tgl_tutup' => ['required', 'date', 'after_or_equal:tgl_buka'],
            'status' => ['required', 'in:draft,buka,tutup'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        // Cek duplikasi bulan & tahun
        $exists = ReportPeriod::where('bulan', $validated['bulan'])
            ->where('tahun', $validated['tahun'])
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'bulan' => "Periode untuk bulan {$validated['bulan']} tahun {$validated['tahun']} sudah terdaftar.",
            ]);
        }

        $period = ReportPeriod::create($validated);

        // Otomatis generate slot laporan untuk anak asuh aktif
        $generated = $period->generateSlotsForActiveChildren();

        return redirect()->route('admin.report-periods.index')
            ->with('success', "Periode {$period->nama} berhasil dibuat. Otomatis men-generate {$generated} slot laporan untuk anak asuh aktif.");
    }

    /**
     * Form edit periode pelaporan.
     */
    public function edit(ReportPeriod $reportPeriod): View
    {
        return view('admin.report_periods.edit', compact('reportPeriod'));
    }

    /**
     * Perbarui data periode pelaporan.
     */
    public function update(Request $request, ReportPeriod $reportPeriod): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'min:2020', 'max:2050'],
            'tgl_buka' => ['required', 'date'],
            'tgl_tutup' => ['required', 'date', 'after_or_equal:tgl_buka'],
            'status' => ['required', 'in:draft,buka,tutup'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $exists = ReportPeriod::where('bulan', $validated['bulan'])
            ->where('tahun', $validated['tahun'])
            ->where('id', '!=', $reportPeriod->id)
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'bulan' => "Periode untuk bulan {$validated['bulan']} tahun {$validated['tahun']} sudah terdaftar pada data lain.",
            ]);
        }

        $reportPeriod->update($validated);

        return redirect()->route('admin.report-periods.index')
            ->with('success', "Periode {$reportPeriod->nama} berhasil diperbarui.");
    }

    /**
     * Toggle status periode (buka <-> tutup).
     */
    public function toggleStatus(ReportPeriod $reportPeriod): RedirectResponse
    {
        $newStatus = $reportPeriod->status === 'buka' ? 'tutup' : 'buka';
        $reportPeriod->update(['status' => $newStatus]);

        $label = $newStatus === 'buka' ? 'dibuka' : 'ditutup';
        return back()->with('success', "Status periode {$reportPeriod->nama} berhasil diubah menjadi {$label}.");
    }

    /**
     * Sinkronisasi / generate slot tambahan untuk anak asuh yang baru aktif.
     */
    public function generateSlots(ReportPeriod $reportPeriod): RedirectResponse
    {
        $count = $reportPeriod->generateSlotsForActiveChildren();

        return back()->with('success', "Berhasil melakukan sinkronisasi: {$count} slot laporan baru berhasil ditambahkan untuk periode {$reportPeriod->nama}.");
    }

    /**
     * Hapus periode (hanya jika belum ada laporan yang diajukan/disetujui).
     */
    public function destroy(ReportPeriod $reportPeriod): RedirectResponse
    {
        $hasSubmitted = $reportPeriod->laporans()
            ->whereIn('status', ['diajukan', 'perlu_revisi', 'disetujui'])
            ->exists();

        if ($hasSubmitted) {
            return back()->with('error', "Periode {$reportPeriod->nama} tidak dapat dihapus karena sudah terdapat laporan yang diajukan atau disetujui.");
        }

        $nama = $reportPeriod->nama;
        $reportPeriod->delete();

        return redirect()->route('admin.report-periods.index')
            ->with('success', "Periode {$nama} berhasil dihapus beserta slot draft di dalamnya.");
    }
}

