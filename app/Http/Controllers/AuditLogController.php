<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AuditLog;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $module = $request->query('module');
        $action = $request->query('action');
        $role = $request->query('role');

        $logs = AuditLog::with('user')
            ->when(
                in_array($module, ['Course', 'Participant', 'Enrollment']),
                function ($query) use ($module) {
                    $query->where('module', $module);
                }
            )
            ->when(
                in_array($action, ['CREATE', 'UPDATE', 'DELETE']),
                function ($query) use ($action) {
                    $query->where('action', $action);
                }
            )
            ->when(
                in_array($role, ['admin', 'operator']),
                function ($query) use ($role) {
                    $query->where('role', $role);
                }
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('audit-logs.index', compact(
            'logs',
            'module',
            'action',
            'role'
        ));
    }
}