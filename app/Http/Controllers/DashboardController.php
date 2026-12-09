<?php

namespace App\Http\Controllers;

use App\Models\AuthorityModel;
use App\Models\User;
use App\Models\UrlModel;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $userinfo = $request->user();
        $canViewDashboard = $userinfo->hasAuthority('dashboard');
        $canViewUsers = $canViewDashboard && $userinfo->hasAuthorities(['superadmin', 'user_management']);
        $canViewAuthority = $canViewDashboard && $userinfo->hasAuthorities(['superadmin', 'authority']);

        if ($request->getting == 'recent_users') {
            abort_unless($request->isMethod('post') && $canViewUsers, 403);

            $data = User::query()->select('id', 'name', 'email', 'active', 'created_at');

            return DataTables::of($data)
                ->whitelist(['name', 'email', 'active', 'created_at'])
                ->addColumn('status', fn (User $row) => view('pages.user.cells.status', compact('row'))->render())
                ->addColumn('created_dateText', fn (User $row) => $row->created_at?->format('M d, Y') ?? '—')
                ->rawColumns(['status'])
                ->make(true);
        }

        abort_unless($request->isMethod('get'), 400);

        $data = $userinfo->authorityLinks()->orderBy('linkName')->get();
        $summary = [];

        if ($canViewUsers) {
            $summary['users'] = User::count();
            $summary['active'] = User::where('active', true)->count();
        }

        if ($canViewAuthority) {
            $summary['links'] = UrlModel::count();
            $summary['assigned'] = AuthorityModel::distinct()->count('user_id');
        }

        return view('dashboard.index', compact('userinfo', 'data', 'summary', 'canViewUsers', 'canViewAuthority'));
    }
}
