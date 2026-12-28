<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = ActivityLog::with('user:id,name,username,role')->latest();

        if ($userId = $request->integer('user_id')) {
            $query->where('user_id', $userId);
        }

        if ($action = $request->input('action')) {
            $query->where('action', $action);
        }

        if ($search = trim((string) $request->input('q'))) {
            $query->where('description', 'like', "%{$search}%");
        }

        $logs = $query->paginate(20)->withQueryString();
        $users = User::orderBy('name')->get(['id', 'name', 'role']);
        $actions = ActivityLog::select('action')->distinct()->orderBy('action')->pluck('action');

        return view('logs.index', compact('logs', 'users', 'actions'));
    }
}
