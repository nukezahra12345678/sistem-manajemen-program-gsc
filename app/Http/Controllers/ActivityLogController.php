<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    /**
     * Display list of activity logs.
     * Accessible exclusively to Manajer and Super Admin.
     * Read-only: strictly no update, edit, or delete endpoints.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        // Enforce role authorization: manager route for manager, admin route for admin
        if ($request->routeIs('manager.*') && (!$user || !$user->isManajer())) {
            abort(403, 'Akses terbatas untuk Manajer.');
        }

        if ($request->routeIs('admin.*') && (!$user || !$user->isAdmin())) {
            abort(403, 'Akses terbatas untuk Administrator.');
        }

        $query = ActivityLog::with('user');

        // Filter Pengguna
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter Aksi
        if ($request->filled('aksi')) {
            $query->where('aksi', $request->aksi);
        }

        // Filter Tanggal
        if ($request->filled('dari_tanggal') && $request->filled('sampai_tanggal')) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->dari_tanggal)->startOfDay(),
                Carbon::parse($request->sampai_tanggal)->endOfDay(),
            ]);
        } elseif ($request->filled('dari_tanggal')) {
            $query->where('created_at', '>=', Carbon::parse($request->dari_tanggal)->startOfDay());
        } elseif ($request->filled('sampai_tanggal')) {
            $query->where('created_at', '<=', Carbon::parse($request->sampai_tanggal)->endOfDay());
        }

        // Search Deskripsi / Subjek
        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('deskripsi', 'like', "%{$keyword}%")
                    ->orWhere('ip_address', 'like', "%{$keyword}%")
                    ->orWhere('subject_type', 'like', "%{$keyword}%");
            });
        }

        $logs = $query->latest('created_at')->orderByDesc('id')->paginate(7)->withQueryString();

        // Dropdown data
        $users = User::orderBy('name')->get(['id', 'name', 'role']);
        $availableActions = ActivityLog::select('aksi')->distinct()->pluck('aksi')->sort()->values();

        return view('activity_logs.index', compact('logs', 'users', 'availableActions'));
    }
}
