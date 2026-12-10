<?php

namespace App\Http\Controllers\Admin;

use App\BlockedNumber;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FraudController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Blocked Numbers';
        $search = trim((string) $request->search);
        $query = BlockedNumber::with('blocker')->latest();
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('phone', 'like', '%' . $search . '%')->orWhere('ip', $search);
            });
        }
        $blocked = $query->paginate(30)->appends(['search' => $search]);
        return view('admin.fraud.index', compact('title', 'blocked', 'search'));
    }

    public function block(Request $request)
    {
        $this->validate($request, [
            'phone' => ['nullable', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/', 'required_without:ip'],
            'ip' => 'nullable|ip|required_without:phone',
            'reason' => 'nullable|max:255',
        ], [
            'phone.regex' => 'সঠিক মোবাইল নম্বর দিন।',
            'phone.required_without' => 'নম্বর অথবা IP দিন।',
        ]);

        $phone = $request->phone ? normalize_phone($request->phone) : null;
        $exists = BlockedNumber::where(function ($q) use ($phone, $request) {
            if ($phone) {
                $q->where('phone', $phone);
            } else {
                $q->where('ip', $request->ip);
            }
        })->exists();

        if (!$exists) {
            BlockedNumber::create([
                'phone' => $phone,
                'ip' => $request->ip ?: null,
                'reason' => $request->reason,
                'blocked_by' => auth()->id(),
            ]);
        }

        Toastr::success(($phone ?: $request->ip) . ' blocked. এখান থেকে আর অর্ডার আসবে না।', 'Blocked');
        return redirect()->back();
    }

    public function unblock(BlockedNumber $blocked)
    {
        $blocked->delete();
        Toastr::success(($blocked->phone ?: $blocked->ip) . ' unblocked.', 'Success');
        return redirect()->back();
    }
}
