<?php

namespace App\Http\Controllers;

use App\Models\AuthorityModel;
use App\Models\User;
use App\Models\UrlModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class AuthorityController extends Controller
{
    public function authority(Request $request)
    {
        if ($request->getting == 'employee') {
            abort_unless($request->isMethod('post'), 405);
            $data = User::query()->select('id', 'name', 'email', 'active')->withCount('authorityLinks');

            return DataTables::of($data)
                ->whitelist(['name', 'email', 'active', 'authority_links_count'])
                ->addColumn('status', fn (User $row) => view('pages.user.cells.status', compact('row'))->render())
                ->addColumn('action', fn (User $row) => view('pages.authority.cells.actions', compact('row'))->render())
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        if ($request->getting == 'url') {
            abort_unless($request->isMethod('post'), 405);
            $data = UrlModel::query()->select('id', 'linkName');

            return DataTables::of($data)->whitelist(['linkName'])->make(true);
        }

        if ($request->type == 'user_access') {
            abort_unless($request->isMethod('post'), 405);
            $request->validate(['id' => ['required', 'integer']]);
            $user = User::findOrFail($request->id, ['id', 'name']);

            $lockedLinkIds = $user->id === $request->user()->id
                ? UrlModel::whereIn('linkName', ['superadmin', 'authority'])->pluck('id')
                : [];

            return response()->json([
                'name' => $user->name,
                'assigned' => AuthorityModel::where('user_id', $user->id)->pluck('linkName_id'),
                'links' => UrlModel::orderBy('linkName')->get(['id', 'linkName']),
                'locked' => $lockedLinkIds,
            ]);
        }

        if ($request->type == 'sync_access') {
            abort_unless($request->isMethod('post'), 405);
            $request->validate([
                'id' => ['required', 'integer', 'exists:users,id'],
                'linkName_ids' => ['nullable', 'array'],
                'linkName_ids.*' => ['integer', 'exists:table_urls,id'],
            ]);

            $linkIds = collect($request->input('linkName_ids') ?? [])->map(fn ($id) => (int) $id)->unique();

            DB::transaction(function () use ($request, $linkIds) {
                $adminLink = UrlModel::where('linkName', 'superadmin')->lockForUpdate()->firstOrFail();
                abort_unless($request->user()->hasAuthorities(['superadmin', 'authority']), 403);

                $user = User::lockForUpdate()->findOrFail($request->id);
                $isSelf = $user->id === $request->user()->id;

                if (! $user->active && $linkIds->contains($adminLink->id)) {
                    throw ValidationException::withMessages(['linkName_ids' => 'Activate this user before granting Super Admin access.']);
                }

                if ($isSelf) {
                    $requiredLinks = UrlModel::whereIn('linkName', ['superadmin', 'authority'])->pluck('id');
                    $linkIds = $linkIds->merge($requiredLinks)->unique();
                }

                $user->authorityLinks()->sync($linkIds->all());
            });

            return response()->json(['message' => 'Access saved.']);
        }

        if ($request->type == 'link') {
            abort_unless($request->isMethod('post'), 405);
            $request->validate([
                'linkName' => ['required', 'string', 'max:80', 'regex:/^[a-z][a-z0-9_]*$/', 'unique:table_urls,linkName'],
            ]);

            UrlModel::create(['linkName' => $request->linkName]);

            return response()->json(['message' => 'Access link created.']);
        }

        abort_unless($request->isMethod('get'), 400);

        return view('pages.authority.index');
    }
}
