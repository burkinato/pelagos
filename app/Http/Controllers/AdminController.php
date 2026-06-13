<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Try fetching basic stats from DB connections.
        $totalAccounts = 0;
        $totalChars = 0;

        try {
            $accountResult = DB::connection('account')->select('SELECT COUNT(*) as cnt FROM TB_User');
            $totalAccounts = $accountResult[0]->cnt;
        } catch (\Exception $e) {
            // Ignore for now
        }

        try {
            $shardResult = DB::connection('shard')->select('SELECT COUNT(*) as cnt FROM _Char');
            $totalChars = $shardResult[0]->cnt;
        } catch (\Exception $e) {
            // Ignore for now
        }

        return view('admin.dashboard', compact('totalAccounts', 'totalChars'));
    }
}
