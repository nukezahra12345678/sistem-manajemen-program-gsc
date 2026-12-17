<?php

namespace App\Http\Controllers;

use App\Models\Survey;
use App\Services\ApplicationWorkflow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TimSurveyController extends Controller
{
    public function __construct(
        protected ApplicationWorkflow $workflow
    ) {}

    /**
     * Display a listing of surveys assigned to the logged-in officer.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        $query = Survey::with(['application.program', 'officer'])
            ->orderByRaw("CASE
                WHEN status = 'dijadwalkan' THEN 1
                WHEN status = 'selesai' THEN 2
                ELSE 3
            END ASC")
            ->latest('created_at')
            ->orderByDesc('id');

        // Isolation: if admin (officer), only see own surveys
        if ($user->isAdmin()) {
            $query->where('petugas_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $surveys = $query->paginate(7)->withQueryString();

        return view('tim.surveys.index', compact('surveys'));
    }

    /**
     * Show survey details and result submission form.
     */
    public function show(Survey $survey): View
    {
        Gate::authorize('view', $survey);

        $survey->load([
            'application.program',
            'application.documents.requirement',
            'photos',
            'officer',
        ]);

        return view('tim.surveys.show', compact('survey'));
    }

    /**
     * Submit survey observation results, score, recommendation, and photos.
     */
    public function submit(Request $request, Survey $survey): RedirectResponse
    {
        Gate::authorize('submit', $survey);

        $request->validate([
            'tanggal_survei' => 'required|date',
            'hasil' => 'required|string|min:5|max:5000',
            'rekomendasi' => 'required|in:layak,tidak_layak,perlu_pertimbangan',
            'skor_kelayakan' => 'required|integer|between:1,100',
            'catatan' => 'nullable|string|max:1000',
            'foto' => 'nullable|array',
            'foto.*' => 'file|image|max:10240',
            'keterangan_foto' => 'nullable|array',
            'keterangan_foto.*' => 'nullable|string|max:255',
        ], [
            'tanggal_survei.required' => 'Tanggal pelaksanaan survei wajib diisi.',
            'hasil.required' => 'Hasil observasi lapangan wajib diisi.',
            'rekomendasi.required' => 'Rekomendasi kelayakan wajib dipilih.',
            'skor_kelayakan.required' => 'Skor kelayakan wajib diisi (1-100).',
            'skor_kelayakan.between' => 'Skor kelayakan harus di antara 1 sampai 100.',
        ]);

        $photosData = [];
        if ($request->hasFile('foto')) {
            foreach ($request->file('foto') as $idx => $photoFile) {
                $path = $photoFile->store("private/survey_photos/{$survey->id}", 'local');
                $keterangan = $request->input("keterangan_foto.{$idx}") ?? null;
                $photosData[] = [
                    'file_path' => $path,
                    'keterangan' => $keterangan,
                ];
            }
        }

        $this->workflow->completeSurvey(
            $survey,
            Auth::user(),
            $request->only(['tanggal_survei', 'hasil', 'rekomendasi', 'skor_kelayakan', 'catatan']),
            $photosData
        );

        return redirect()->route('tim.surveys.show', $survey->id)
            ->with('success', 'Hasil survei lapangan berhasil disimpan dan pengajuan telah dialihkan ke tahap menunggu keputusan manajer.');
    }
}
