<?php

namespace App\Http\Controllers\Admin;

use App\Contact_us;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // for header
        $title = 'Messages';
        $messeges = Contact_us::latest()->paginate(100);

        return view('admin.website.message',compact('title','messeges'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Contact_us  $contact_us
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Contact_us::find($id)->delete();

        Toastr::success('Message Successfully Deleted!' ,'Success');
        return redirect()->back();
    }

    /**
     * Delete selected messages, or all messages when "all" is requested.
     */
    public function bulkDelete(Request $request)
    {
        if ($request->input('all') == 1) {
            $count = Contact_us::count();
            Contact_us::query()->delete();
        } else {
            $ids = array_filter((array) $request->input('ids', []), 'is_numeric');
            if (empty($ids)) {
                Toastr::error('কোনো মেসেজ সিলেক্ট করা হয়নি!', 'Error');
                return redirect()->back();
            }
            $count = Contact_us::whereIn('id', $ids)->delete();
        }

        Toastr::success($count . ' টি মেসেজ ডিলিট হয়েছে!', 'Success');
        return redirect()->back();
    }
}
