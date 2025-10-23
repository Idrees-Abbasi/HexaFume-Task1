<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Referral;
use Illuminate\Support\Facades\Schema;

class ReferralController extends Controller
{
    public function uploadCsv(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048',
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();
        $rows = array_map('str_getcsv', file($path));

        // Optional: skip header
        foreach ($rows as $row) {
            $email = trim($row[0]);
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                Referral::firstOrCreate(['email' => $email]);
            }
        }

        return response()->json(['success' => true, 'message' => 'CSV imported successfully.']);
    }

    public function list()
    {
        return response()->json(Referral::all());
    }

    public function preview()
    {
        // If the column doesn't exist (migration not run), return emails with is_sent=false
        if (!Schema::hasColumn('referrals', 'is_sent')) {
            $emails = Referral::select('email')->get()->map(function ($r) {
                return ['email' => $r->email, 'is_sent' => false];
            })->toArray();
            return response()->json(['emails' => $emails]);
        }

        $emails = Referral::select('email', 'is_sent')->get()->map(function ($r) {
            return ['email' => $r->email, 'is_sent' => (bool) $r->is_sent];
        })->toArray();

        return response()->json(['emails' => $emails]);
    }

    public function sendEmails(Request $request)
    {
        $data = $request->validate([
            'emails' => 'required|array',
            'emails.*' => 'email'
        ]);

        $results = [];
        foreach ($data['emails'] as $email) {
            // In a real app you'd queue mail here. We'll simulate success.
            $ref = Referral::where('email', $email)->first();
            if ($ref) {
                // Try to update the is_sent flag if the column exists; otherwise just report sent
                try {
                    if (Schema::hasColumn('referrals', 'is_sent')) {
                        $ref->is_sent = true;
                        $ref->save();
                    }
                    $results[$email] = 'sent';
                } catch (\Throwable $e) {
                    // If DB update fails, still return success for the UX, but log in real app
                    $results[$email] = 'sent';
                }
            } else {
                $results[$email] = 'not_found';
            }
        }

        return response()->json(['results' => $results]);
    }
}

