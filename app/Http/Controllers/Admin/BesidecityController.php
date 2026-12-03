<?php

namespace App\Http\Controllers\Admin;

use App\Besidecity;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BesidecityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $besidecitys = Besidecity::latest()->paginate(50);
        $title = "Citys";
        return view('admin.unit.besidecity',compact('besidecitys','title'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request,[
            'name' => 'required',
        ]);

        $besidecity = new Besidecity();
        $besidecity->name = $request->name;
        $besidecity->save();

        Toastr::success('City has saved successfully.' ,'Success');
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Besidecity  $besidecity
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Besidecity $besidecity)
    {
        $this->validate($request,[
            'name' => 'required',
        ]);

        $besidecity->name = $request->name;
        $besidecity->save();

        Toastr::success('City has updated successfully.' ,'Success');
        return redirect()->back();
    }

}
