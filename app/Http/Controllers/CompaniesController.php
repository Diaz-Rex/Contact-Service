<?php

namespace App\Http\Controllers;

use App\Models\companiesModel;
use App\Models\ContactsModel;
use App\Models\EmailsModel;
use App\Models\GoogleRecordModel;
use App\Models\ConnectCompaniesModel;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class CompaniesController extends Controller
{
    private function connectionTypeName(int $type): string
    {
        return [
            0 => 'Website', 1 => 'Facebook', 2 => 'YouTube', 3 => 'Instagram', 4 => 'TikTok',
            5 => 'LinkedIn', 6 => 'X (Twitter)', 7 => 'Pinterest', 8 => 'WhatsApp', 9 => 'Telegram',
            10 => 'Messenger', 11 => 'Snapchat', 12 => 'Reddit', 13 => 'Threads', 14 => 'Discord',
            15 => 'Twitch', 16 => 'Vimeo', 17 => 'WeChat', 18 => 'LINE', 19 => 'Viber',
        ][$type] ?? 'Other';
    }

    public function guest(): View
    {
        $companies = companiesModel::query()
            ->select('id', 'logo_path', 'company_name', 'category', 'color_scheme')
            ->orderBy('company_name')
            ->get();

        return view('companies.guest', compact('companies'));
    }

    public function guestUserInfo(string $id): View
    {
        try {
            $companyId = Crypt::decryptString($id);
            abort_unless(ctype_digit($companyId), 404);
        } catch (DecryptException $exception) {
            abort(404);
        }

        $company = companiesModel::findOrFail($companyId, ['id', 'company_name', 'logo_path', 'category', 'color_scheme']);
        $contacts = ContactsModel::where('companies_id', $company->id)
            ->orderBy('contact_nane')
            ->get(['contact_nane', 'contact']);

        $emails = EmailsModel::where('companies_id', $company->id)
            ->orderBy('email_name')->get(['email_name', 'email']);

        $locations = GoogleRecordModel::where('companies_id', $company->id)
            ->orderBy('address')
            ->get(['id', 'address', 'latitude', 'longitude']);

        $connectionLogos = ['website', 'facebook', 'youtube', 'instagram', 'tiktok', 'linkedin', 'x', 'pinterest', 'whatsapp', 'telegram', 'messenger', 'snapchat', 'reddit', 'threads', 'discord', 'twitch', 'vimeo', 'wechat', 'line', 'viber'];
        $connections = ConnectCompaniesModel::where('companies_id', $company->id)
            ->orderBy('type')
            ->get(['id', 'type', 'link'])
            ->map(function ($connection) use ($connectionLogos) {
                $type = (int) $connection->type;
                return [
                    'id' => $connection->id,
                    'name' => $this->connectionTypeName($type),
                    'link' => $connection->link,
                    'logo' => asset('assets/logos/' . ($connectionLogos[$type] ?? 'website') . '.svg'),
                ];
            });

        return view('companies.guestUserInfo', compact('company', 'contacts', 'emails', 'locations', 'connections'));
    }

    public function guestAdmin(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('companies.guest_admin');
        }

        if ($request->getting === 'guest_admin') {
            $companiesData = companiesModel::query()
                ->leftJoin('users as creator', 'creator.id', '=', 'companies.created_by')
                ->select('companies.id', 'companies.logo_path', 'companies.company_name', 'companies.category',
                    'companies.color_scheme', 'companies.created_when', 'creator.name as creator_name');

            return DataTables::of($companiesData)
                ->whitelist(['companies.company_name', 'companies.category', 'companies.color_scheme', 'companies.created_when', 'creator.name'])
                ->addColumn('view', function ($row) {
                    $url = route('guest-admin.company', ['id' => Crypt::encryptString((string) $row->id)]);
                    return '<a href="' . e($url) . '" class="guest-company-view-icon" title="View contacts" aria-label="View contacts">'
                        . '<i class="fa-solid fa-eye" aria-hidden="true"></i></a>';
                })
                
                ->addColumn('logo', function ($row) {
                    if (! $row->logo_path) {
                        return 'â€”';
                    }

                    return '<img class="guest-company-logo" src="' . e(asset($row->logo_path)) . '" alt="" loading="lazy">';
                })
                ->editColumn('color_scheme', function ($row) {
                    $colors = array_map('trim', explode(',', $row->color_scheme ?? ''));
                    if (count($colors) !== 2 || ! collect($colors)->every(fn ($color) => preg_match('/^#[0-9a-f]{6}$/iD', $color))) {
                        return 'â€”';
                    }

                    $first = e($colors[0]);
                    $second = e($colors[1]);

                    return '<span class="guest-company-color"><span class="guest-company-swatch" style="background-color: '
                        . $first . '" aria-hidden="true"></span><span class="guest-company-swatch" style="background-color: '
                        . $second . '" aria-hidden="true"></span>' . $first . ', ' . $second . '</span>';
                })
                ->addColumn('created_date', function ($row) {
                    return $row->created_when?->format('M d, Y g:i A') ?? 'â€”';
                })
                ->rawColumns(['view', 'logo', 'color_scheme'])
                ->make(true);
        }

        if ($request->type === 'get_company') {
            $request->validate(['id' => ['required', 'integer']]);

            $company = companiesModel::findOrFail($request->id, ['id', 'company_name', 'category', 'color_scheme', 'logo_path']);

            return response()->json([
                'id' => $company->id,
                'company_name' => $company->company_name,
                'category' => $company->category,
                'color_scheme' => $company->color_scheme,
                'logo_url' => $company->logo_path ? asset($company->logo_path) : null,
            ]);
        }

        if ($request->type === 'add_company' || $request->type === 'edit_company') {
            $request->validate([
                'id' => [$request->type === 'edit_company' ? 'required' : 'nullable', 'integer'],
                'company_name' => ['required', 'string', 'max:255'],
                'category' => ['nullable', 'string', 'max:255'],
                'color_scheme' => ['required', 'string', 'regex:/^#[0-9a-f]{6},\s*#[0-9a-f]{6}$/iD'],
                'logo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            ]);

            $attributes = $request->only('company_name', 'category', 'color_scheme');
            $attributes['category'] = $request->input('category');
            $logo = $request->file('logo');
            $logoDirectory = 'assets/img/companies-logo';
            $logoPath = null;
            $previousLogoPath = null;
            $backupPath = null;

            try {
                DB::transaction(function () use ($request, $attributes, $logo, $logoDirectory, &$logoPath, &$previousLogoPath, &$backupPath) {
                    if ($request->type === 'edit_company') {
                        $company = companiesModel::lockForUpdate()->findOrFail($request->id);
                    } else {
                        $company = new companiesModel();
                        $company->created_by = $request->user()->id;
                        $company->created_when = now();
                    }
                    $company->fill($attributes);

                    if ($logo !== null) {
                        $previousLogoPath = $company->logo_path;
                        $prefix = $logoDirectory . '/';
                        $filename = $previousLogoPath && str_starts_with($previousLogoPath, $prefix)
                            ? substr($previousLogoPath, strlen($prefix)) : '';

                        if ($filename && preg_match('/^[a-z0-9][a-z0-9_. -]*\.(jpg|jpeg|png|webp|gif)$/iD', $filename) === 1
                            && File::isFile(public_path($previousLogoPath))
                            && ! companiesModel::where('logo_path', $previousLogoPath)->where('id', '!=', $company->id)->exists()) {
                            $backupDirectory = storage_path('app/company-logo-backups');
                            File::ensureDirectoryExists($backupDirectory);
                            $candidateBackup = $backupDirectory . DIRECTORY_SEPARATOR . Str::uuid();
                            if (! File::move(public_path($previousLogoPath), $candidateBackup)) {
                                throw new RuntimeException('Could not remove the previous company logo.');
                            }
                            $backupPath = $candidateBackup;
                        }

                        File::ensureDirectoryExists(public_path($logoDirectory));
                        $filename = Str::uuid() . '.' . $logo->extension();
                        $logo->move(public_path($logoDirectory), $filename);
                        $logoPath = $logoDirectory . '/' . $filename;
                        $company->logo_path = $logoPath;
                    }

                    $company->save();
                });
            } catch (Throwable $exception) {
                if ($backupPath !== null) {
                    try {
                        if (! File::move($backupPath, public_path($previousLogoPath))) {
                            throw new RuntimeException('Could not restore the previous company logo.');
                        }
                    } catch (Throwable $restoreException) {
                        report($restoreException);
                    }
                }

                if ($logoPath !== null) {
                    try {
                        if (! companiesModel::where('logo_path', $logoPath)->exists()) {
                            File::delete(public_path($logoPath));
                        }
                    } catch (Throwable $cleanupException) {
                        report($cleanupException);
                    }
                }
                throw $exception;
            }

            if ($backupPath !== null) {
                File::delete($backupPath);
            }

            if ($request->type === 'add_company') {
                return response()->json(['message' => 'Company added.'], 201);
            }

            return response()->json(['message' => 'Company updated.']);
        }

        abort(400);
    }

    public function guestPerCompanies(Request $request, string $id)
    {
        try {
            $companyId = Crypt::decryptString($id);
            abort_unless(ctype_digit($companyId), 404);
        } catch (DecryptException $exception) {
            abort(404);
        }

        $company = companiesModel::findOrFail($companyId);

        if ($request->getting === 'connections') {
            $data = ConnectCompaniesModel::query()
                ->leftJoin('users as creator', 'creator.id', '=', 'connect_companies.created_by')
                ->where('connect_companies.companies_id', $company->id)
                ->select('connect_companies.id', 'connect_companies.type', 'connect_companies.link', 'connect_companies.created_when', 'creator.name as creator_name');

            return DataTables::of($data)
                ->whitelist(['connect_companies.type', 'connect_companies.link', 'connect_companies.created_when', 'creator.name'])
                ->editColumn('type', fn ($row) => $this->connectionTypeName((int) $row->type))
                ->addColumn('logo', function ($row) {
                    $logos = ['website', 'facebook', 'youtube', 'instagram', 'tiktok', 'linkedin', 'x', 'pinterest', 'whatsapp', 'telegram', 'messenger', 'snapchat', 'reddit', 'threads', 'discord', 'twitch', 'vimeo', 'wechat', 'line', 'viber'];
                    $logo = $logos[(int) $row->type] ?? 'website';

                    return '<img src="' . e(asset('assets/logos/' . $logo . '.svg')) . '" alt="' . e($this->connectionTypeName((int) $row->type)) . ' logo" class="connection-logo" loading="lazy">';
                })
                ->addColumn('created_date', fn ($row) => $row->created_when ? \Illuminate\Support\Carbon::parse($row->created_when)->format('M d, Y g:i A') : '—')
                ->rawColumns(['logo'])
                ->make(true);
        }

        if ($request->type === 'get_connection') {
            $request->validate(['id' => ['required', 'integer']]);
            $connection = ConnectCompaniesModel::where('companies_id', $company->id)->findOrFail($request->id);

            return response()->json($connection->only('id', 'type', 'link'));
        }

        if (in_array($request->type, ['add_connection', 'edit_connection'], true)) {
            $request->validate([
                'id' => [$request->type === 'edit_connection' ? 'required' : 'nullable', 'integer'],
                'connection_type' => ['required', 'integer', 'between:0,19'],
                'link' => ['required', 'string', 'url', 'max:2048'],
            ]);

            $connection = $request->type === 'edit_connection'
                ? ConnectCompaniesModel::where('companies_id', $company->id)->findOrFail($request->id)
                : new ConnectCompaniesModel();
            if ($request->type === 'add_connection') {
                $connection->companies_id = $company->id;
                $connection->created_by = $request->user()->id;
                $connection->created_when = now();
            }
            $connection->fill(['type' => $request->connection_type, 'link' => $request->link])->save();

            return response()->json(['message' => $request->type === 'add_connection' ? 'Connection added.' : 'Connection updated.']);
        }

        if ($request->getting === 'locations') {
            $data = GoogleRecordModel::query()
                ->leftJoin('users as creator', 'creator.id', '=', 'google_records.created_by')
                ->where('google_records.companies_id', $company->id)
                ->select('google_records.id', 'google_records.address', 'google_records.latitude', 'google_records.longitude', 'google_records.google_place_id', 'google_records.created_when', 'creator.name as creator_name');

            return DataTables::of($data)
                ->whitelist(['google_records.address', 'google_records.created_when', 'creator.name'])
                ->addColumn('created_date', fn ($row) => $row->created_when?->format('M d, Y g:i A') ?? '—')
                ->make(true);
        }

        if ($request->type === 'get_location') {
            $request->validate(['id' => ['required', 'integer']]);
            $location = GoogleRecordModel::where('companies_id', $company->id)->findOrFail($request->id);

            return response()->json($location->only('id', 'address', 'latitude', 'longitude', 'google_place_id'));
        }

        if (in_array($request->type, ['add_location', 'edit_location'], true)) {
            $request->validate([
                'id' => [$request->type === 'edit_location' ? 'required' : 'nullable', 'integer'],
                'address' => ['required', 'string', 'max:255'],
                'latitude' => ['required', 'numeric', 'between:-90,90'],
                'longitude' => ['required', 'numeric', 'between:-180,180'],
                'google_place_id' => ['nullable', 'string', 'max:255'],
            ]);

            $location = $request->type === 'edit_location'
                ? GoogleRecordModel::where('companies_id', $company->id)->findOrFail($request->id)
                : new GoogleRecordModel();

            if ($request->type === 'add_location') {
                $location->companies_id = $company->id;
                $location->created_by = $request->user()->id;
                $location->created_when = now();
            }

            $location->fill($request->only('address', 'latitude', 'longitude', 'google_place_id'))->save();

            return response()->json(['message' => $request->type === 'add_location' ? 'Location added.' : 'Location updated.']);
        }

        if ($request->type === 'delete_location') {
            $request->validate(['id' => ['required', 'integer']]);
            GoogleRecordModel::where('companies_id', $company->id)->findOrFail($request->id)->delete();

            return response()->json(['message' => 'Location deleted.']);
        }

        if ($request->getting === 'contacts') {
            $data = ContactsModel::query()
                ->leftJoin('users as creator', 'creator.id', '=', 'contacts.created_by')
                ->where('contacts.companies_id', $company->id)
                ->select('contacts.id', 'contacts.contact_nane', 'contacts.contact', 'contacts.created_when', 'creator.name as creator_name');

            return DataTables::of($data)
                ->whitelist(['contacts.contact_nane', 'contacts.contact', 'contacts.created_when', 'creator.name'])
                ->addColumn('created_date', function ($row) {
                    return $row->created_when?->format('M d, Y g:i A') ?? '—';
                })
                ->make(true);
        }

        if ($request->getting === 'emails') {
            $data = EmailsModel::query()
                ->leftJoin('users as creator', 'creator.id', '=', 'emails.created_by')
                ->where('emails.companies_id', $company->id)
                ->select('emails.id', 'emails.email_name', 'emails.email', 'emails.created_when', 'creator.name as creator_name');

            return DataTables::of($data)
                ->whitelist(['emails.email_name', 'emails.email', 'emails.created_when', 'creator.name'])
                ->addColumn('created_date', function ($row) {
                    return $row->created_when?->format('M d, Y g:i A') ?? '—';
                })
                ->make(true);
        }

        if ($request->type === 'get_email') {
            $request->validate(['id' => ['required', 'integer']]);
            $email = EmailsModel::where('companies_id', $company->id)->findOrFail($request->id);

            return response()->json($email->only('id', 'email_name', 'email'));
        }

        if ($request->type === 'add_email' || $request->type === 'edit_email') {
            $request->validate([
                'id' => [$request->type === 'edit_email' ? 'required' : 'nullable', 'integer'],
                'email_name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
            ]);

            if ($request->type === 'edit_email') {
                $email = EmailsModel::where('companies_id', $company->id)->findOrFail($request->id);
            } else {
                $email = new EmailsModel();
                $email->companies_id = $company->id;
                $email->created_by = $request->user()->id;
                $email->created_when = now();
            }

            $email->email_name = $request->email_name;
            $email->email = $request->email;
            $email->save();

            return response()->json(['message' => $request->type === 'add_email' ? 'Email added.' : 'Email updated.']);
        }

        if ($request->type === 'get_contact') {
            $request->validate(['id' => ['required', 'integer']]);
            $contact = ContactsModel::where('companies_id', $company->id)->findOrFail($request->id);

            return response()->json($contact->only('id', 'contact_nane', 'contact'));
        }

        if ($request->type === 'add_contact' || $request->type === 'edit_contact') {
            $request->validate([
                'id' => [$request->type === 'edit_contact' ? 'required' : 'nullable', 'integer'],
                'contact_nane' => ['nullable', 'string', 'max:255'],
                'contact' => ['required', 'string', 'max:255'],
            ]);

            if ($request->type === 'edit_contact') {
                $contact = ContactsModel::where('companies_id', $company->id)->findOrFail($request->id);
            } else {
                $contact = new ContactsModel();
                $contact->companies_id = $company->id;
                $contact->created_by = $request->user()->id;
                $contact->created_when = now();
            }

            $contact->contact_nane = $request->filled('contact_nane') ? $request->contact_nane : null;
            $contact->contact = $request->contact;
            $contact->save();

            return response()->json(['message' => $request->type === 'add_contact' ? 'Contact added.' : 'Contact updated.']);
        }

        if ($request->isMethod('get')) {
            return view('companies.guestPercompanies', compact('company', 'id'));
        }

        abort(400);
    }
}
