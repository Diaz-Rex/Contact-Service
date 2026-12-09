<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            $links = [
                ['linkName' => 'dashboard'],
                ['linkName' => 'superadmin'],
                ['linkName' => 'authority'],
                ['linkName' => 'user_management'],
            ];

            $adminLinkId = DB::table('table_urls')->where('linkName', 'superadmin')->lockForUpdate()->value('id');
            DB::table('table_urls')->upsert($links, ['linkName'], ['linkName']);

            $access = DB::table('users')->crossJoin('table_urls')
                ->leftJoin('authority as admin_access', function ($join) use ($adminLinkId) {
                    $join->on('admin_access.user_id', '=', 'users.id')->where('admin_access.linkName_id', $adminLinkId);
                })
                ->leftJoin('authority as current_access', function ($join) {
                    $join->on('current_access.user_id', '=', 'users.id')
                        ->on('current_access.linkName_id', '=', 'table_urls.id');
                })
                ->select('users.id', 'table_urls.id')
                ->where(function ($query) {
                    $query->where('table_urls.linkName', 'dashboard')
                        ->orWhere(function ($query) {
                            $query->whereIn('table_urls.linkName', ['authority', 'user_management'])
                                ->whereNotNull('admin_access.id');
                        });
                })
                ->whereNull('current_access.id');

            DB::table('authority')->insertUsing(['user_id', 'linkName_id'], $access);
        });
    }

    public function down(): void
    {
        // Keep grants that could have existed before the backfill or been edited afterward.
    }
};
