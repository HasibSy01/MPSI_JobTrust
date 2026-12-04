<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogSistem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LogSistemController extends Controller
{
    public function index(Request $request): JsonResponse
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

        return response()->json($query->paginate(25));
    }
}
