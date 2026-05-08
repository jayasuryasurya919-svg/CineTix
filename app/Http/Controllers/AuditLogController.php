<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::query();
        $quickFilter = (string) $request->query('quick', '');

        if ($quickFilter === 'auth_activity') {
            $query->whereIn('action', ['login', 'logout']);
        } elseif ($quickFilter === 'admin_changes') {
            $query->where('entity_type', 'App\\Models\\Admin')
                ->whereIn('action', ['create', 'update', 'delete']);
        } elseif ($quickFilter === 'delete_activity') {
            $query->where('action', 'delete');
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('user_type')) {
            $query->where('user_type', $request->user_type);
        }

        if ($request->filled('entity_type')) {
            $query->where('entity_type', $request->entity_type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->with('user')->orderByDesc('created_at')->paginate(20)->withQueryString();

        // Statistics
        $stats = [
            'total_today' => AuditLog::whereDate('created_at', today())->count(),
            'total_week' => AuditLog::where('created_at', '>=', now()->subDays(7))->count(),
            'actions_today' => AuditLog::whereDate('created_at', today())
                ->selectRaw('action, count(*) as count')
                ->groupBy('action')
                ->pluck('count', 'action'),
        ];

        $actions = AuditLog::distinct('action')->pluck('action');
        $entityTypes = AuditLog::distinct('entity_type')->pluck('entity_type')->filter();

        return view('admin.audit.index', compact('logs', 'stats', 'actions', 'entityTypes', 'quickFilter'));
    }

    public function show(AuditLog $audit)
    {
        return view('admin.audit.show', compact('audit'));
    }
}
