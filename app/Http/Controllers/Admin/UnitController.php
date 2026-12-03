<?php

namespace App\Http\Controllers\Admin;

use App\Unit;
use App\UnitValue;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $units = Unit::paginate(50);
        $title = "Units";
        return view('admin.unit.unit',compact('units','title'));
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
            'status' => 'required',
        ]);


        $unit = new Unit();
        $unit->name = $request->name;
        $unit->status = $request->status;
        $unit->save();

        Toastr::success('Unit Successfully Save :)' ,'Success');
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Unit  $unit
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Unit $unit)
    {
        $this->validate($request,[
            'name' => 'required',
            'status' => 'required',
        ]);


        $unit->name = $request->name;
        $unit->status = $request->status;
        $unit->save();

        Toastr::success('Unit Successfully Update' ,'Success');
        return redirect()->back();
    }
    
    public function unit_value($id)
    {
        $unit = Unit::find($id);
        $values = UnitValue::where('unit_id',$unit->id)->orderBy('id','desc')->paginate(50);
        $title = $unit->name;
        return view('admin.unit.value',compact('values','title','unit'));
    }

    public function value_post(Request $request)
    {
        $this->validate($request,[
            'unit_id' => 'required',
            'name' => 'required',
        ]);


        $value = new UnitValue();
        $value->unit_id = $request->unit_id;
        $value->name = $request->name;
        $value->save();

        Toastr::success('Value has saved successfully.' ,'Success');
        return redirect()->back();
    }
    
    public function value_update(Request $request)
    {
        $this->validate($request,[
            'id' => 'required',
            'unit_id' => 'required',
            'name' => 'required',
        ]);


        $value = UnitValue::find($request->id);
        $value->unit_id = $request->unit_id;
        $value->name = $request->name;
        $value->save();

        Toastr::success('Value has update successfully.' ,'Success');
        return redirect()->back();
    }


}
