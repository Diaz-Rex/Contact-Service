<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UrlModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        if ($request->getting == 'users') {
            abort_unless($request->isMethod('post'), 405);

            $data = User::query()->select('id', 'name', 'email', 'active', 'created_at')
                ->withExists(['authorityLinks as is_superadmin' => fn ($query) => $query->where('linkName', 'superadmin')]);
            $canManageAdmins = $request->user()->hasAuthorities(['superadmin', 'authority']);
            $currentUserId = $request->user()->id;

            if (in_array($request->input('filter_active'), ['0', '1'], true)) {
                $data->where('active', $request->boolean('filter_active'));
            }

            return DataTables::of($data)
                ->whitelist(['name', 'email', 'active', 'created_at'])
                ->addColumn('status', fn (User $row) => view('pages.user.cells.status', compact('row'))->render())
                ->addColumn('created_dateText', fn (User $row) => $row->created_at?->format('M d, Y') ?? '—')
                ->addColumn('action', function (User $row) use ($canManageAdmins, $currentUserId) {
                    return view('pages.user.cells.actions', compact('row', 'canManageAdmins', 'currentUserId'))->render();
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        if ($request->type == 'get_user') {
            abort_unless($request->isMethod('post'), 405);
            $request->validate(['id' => ['required', 'integer']]);

            $user = User::findOrFail($request->id, ['id', 'name', 'email']);
            $this->authorizeUserEdit($request, $user);

            return response()->json($user);
        }

        if ($request->type == 'create_user') {
            abort_unless($request->isMethod('post'), 405);
            $attributes = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
            ]);

            $attributes['password'] = Hash::make($attributes['password']);
            DB::transaction(function () use ($attributes) {
                $dashboardLink = UrlModel::where('linkName', 'dashboard')->firstOrFail();
                $user = User::create($attributes + ['active' => true]);
                $user->authorityLinks()->attach($dashboardLink->id);
            });

            return response()->json(['message' => 'User created.']);
        }

        if ($request->type == 'update_user') {
            abort_unless($request->isMethod('post'), 405);
            $request->validate(['id' => ['required', 'integer']]);
            DB::transaction(function () use ($request) {
                UrlModel::where('linkName', 'superadmin')->lockForUpdate()->firstOrFail();
                abort_unless($request->user()->hasAuthorities(['superadmin', 'user_management']), 403);

                $user = User::lockForUpdate()->findOrFail($request->id);
                $this->authorizeUserEdit($request, $user);

                $attributes = $request->validate([
                    'name' => ['required', 'string', 'max:255'],
                    'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
                    'password' => ['nullable', 'string', 'min:8', 'max:72', 'confirmed'],
                ]);

                if (! $request->filled('password')) {
                    unset($attributes['password']);
                }

                if ($user->email !== $attributes['email']) {
                    $user->email_verified_at = null;
                }

                if (isset($attributes['password'])) {
                    $attributes['password'] = Hash::make($attributes['password']);
                    $user->setRememberToken(Str::random(60));
                }

                $user->fill($attributes)->save();
            });

            return response()->json(['message' => 'User updated.']);
        }

        if ($request->type == 'enable' || $request->type == 'disable') {
            abort_unless($request->isMethod('post'), 405);
            $request->validate(['id' => ['required', 'integer']]);
            $active = $request->type == 'enable';

            DB::transaction(function () use ($request, $active) {
                UrlModel::where('linkName', 'superadmin')->lockForUpdate()->firstOrFail();
                abort_unless($request->user()->hasAuthorities(['superadmin', 'user_management']), 403);

                $user = User::lockForUpdate()->findOrFail($request->id);

                if (! $active && $user->hasAuthority('superadmin')) {
                    throw ValidationException::withMessages(['id' => 'Remove Super Admin access before deactivating this user.']);
                }

                $user->active = $active;
                if (! $active) {
                    $user->setRememberToken(Str::random(60));
                }
                $user->save();
            });

            return response()->json(['message' => $active ? 'User activated.' : 'User deactivated.']);
        }

        abort_unless($request->isMethod('get'), 400);

        return view('pages.user.user-management');
    }

    private function authorizeUserEdit(Request $request, User $user): void
    {
        if ($request->user()->id !== $user->id && $user->hasAuthority('superadmin')) {
            abort_unless($request->user()->hasAuthorities(['superadmin', 'authority']), 403);
        }
    }
}
