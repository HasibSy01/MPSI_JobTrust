<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogSistem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogSistemController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $query = LogSistem::query()
            ->with('user')
            ->latest('created_at')
            ->latest('id');

        if ($aksi = trim((string) $request->query('aksi', ''))) {
            $query->where('aksi', $aksi);
        }

        if ($statusBadge = trim((string) $request->query('status_badge', ''))) {
            $query->where('status_badge', $statusBadge);
        }

        if ($tanggal = trim((string) $request->query('tanggal', ''))) {
            $query->whereDate('created_at', $tanggal);
        }

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($sub) use ($search): void {
                $sub->where('aktor_modul', 'like', "%{$search}%")
                    ->orWhere('aktivitas_hasil', 'like', "%{$search}%")
                    ->orWhere('target', 'like', "%{$search}%")
                    ->orWhere('aksi', 'like', "%{$search}%")
                    ->orWhere('entitas', 'like', "%{$search}%");
            });
        }

        $logs = $query->paginate(25);

        if ($request->expectsJson()) {
            return response()->json($logs);
        }

        $aksiOptions = LogSistem::query()->select('aksi')->distinct()->orderBy('aksi')->pluck('aksi');
        $statusOptions = LogSistem::query()->select('status_badge')->distinct()->orderBy('status_badge')->pluck('status_badge');

        return view('admin.log-sistem.index', [
            'logs' => $logs,
            'aksiOptions' => $aksiOptions,
            'statusOptions' => $statusOptions,
        ]);
    }
}
