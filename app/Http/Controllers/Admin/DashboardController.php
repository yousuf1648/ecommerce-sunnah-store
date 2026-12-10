<?php

namespace App\Http\Controllers\Admin;

use App\Product;
use App\Order;
use App\Contact_us;
use App\User;
use Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $notSale = ['Canceled', 'Refund', 'Return'];
        $sale = function ($from, $to = null) use ($notSale) {
            $q = Order::where('created_at', '>=', $from)->whereNotIn('order_status', $notSale);
            if ($to) {
                $q->where('created_at', '<=', $to);
            }
            return $q->selectRaw('COUNT(*) as c, COALESCE(SUM(total),0) as t')->first();
        };

        $now = Carbon::now();
        $todaySale = $sale($now->copy()->startOfDay());
        $yesterdaySale = $sale($now->copy()->subDay()->startOfDay(), $now->copy()->subDay());
        $monthSale = $sale($now->copy()->startOfMonth());
        // last month up to the same day/time, for a fair comparison
        $lastMonthSale = $sale($now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow());

        $statusCounts = Order::selectRaw('order_status, COUNT(*) as c')->groupBy('order_status')->pluck('c', 'order_status');
        $allorder = $statusCounts->sum();
        $riskyPending = Order::whereIn('order_status', ['Pending', 'Confirmed'])->where('risk_score', '>=', 50)->count();

        // last 7 days
        $daily = Order::where('created_at', '>=', $now->copy()->subDays(6)->startOfDay())
            ->whereNotIn('order_status', $notSale)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c, COALESCE(SUM(total),0) as t')
            ->groupBy('d')->get()->keyBy('d');
        $week = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = $now->copy()->subDays($i);
            $row = $daily->get($day->toDateString());
            $week[] = ['label' => $day->format('D'), 'date' => $day->format('d M'), 'total' => $row ? (float) $row->t : 0, 'count' => $row ? (int) $row->c : 0];
        }
        $weekMax = max(array_column($week, 'total'));
        $weekTotal = array_sum(array_column($week, 'total'));

        $recentOrders = Order::latest()->limit(8)->get();
        $lowStock = Product::whereNotNull('stock')->where('stock', '<=', 5)->orderBy('stock')->limit(6)->get(['id', 'title', 'stock']);

        $product = Product::count();
        $activeProducts = Product::where('status', 'Active')->count();
        $messeges = Contact_us::count();
        $users = User::where('role_id', 2)->count();
        $landingPages = \App\LandingPage::where('status', 'Active')->count();

        return view('admin.dashboard', compact(
            'todaySale', 'yesterdaySale', 'monthSale', 'lastMonthSale', 'statusCounts', 'allorder', 'riskyPending',
            'week', 'weekMax', 'weekTotal', 'recentOrders', 'lowStock', 'product', 'activeProducts', 'messeges', 'users', 'landingPages'
        ));
    }

    public function member()
    {
        $title = "Members";
        $users = User::where('role_id',2)->latest()->paginate(15);
        $search = null;
        return view('admin.member',compact('title','users','search'));
    }

    public function member_search(Request $request)
    {
        $search = $request->search;

        $query = User::query();
        if (isset($search)) {
            $query = $query->where('name','LIKE','%'.$search.'%');
            $query = $query->orWhere('phone', 'LIKE', '%'.$search.'%');
            $query = $query->orWhere('email', 'LIKE', '%'.$search.'%');
        }

        $query = $query->where('role_id',2)->latest()->paginate(15);
        $query->withPath('?search='.$search);

        $users = $query;
        $title = "Members";
        return view('admin.member',compact('title','users','search'));
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function updatePassword(Request $request)
    {
        $this->validate($request,[
            'old_password' => 'required',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $hashedPassword = Auth::user()->password;
        if (Hash::check($request->old_password,$hashedPassword))
        {
            if (!Hash::check($request->password,$hashedPassword))
            {
                $user = User::find(Auth::id());
                $user->password = Hash::make($request->password);
                $user->save();
                Toastr::success('Password Successfully Changed','Success');
                Auth::logout();
                
                Auth::logoutOtherDevices($request->old_password);
                return redirect()->back();
            } else {
                Toastr::error('New password cannot be the same as old password.','Error');
                return redirect()->back();
            }
        } else {
            Toastr::error('Current password not match.','Error');
            return redirect()->back();
        }

    }



}
