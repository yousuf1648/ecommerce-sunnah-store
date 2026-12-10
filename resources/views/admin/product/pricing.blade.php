@extends('layouts.backend.app')

@section('title')
    {{$title}}
@stop

@push('css')

@endpush

@section('content')

  <div class="row">
    <div class="col-sm-12">
    
        <div class="card mb-4 mt-4">
            <div class="card-header">
                Product Pricing ( {{$product->title}} )
            </div>

            <form action="{{ route('admin.product_pricing_post') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{$product->id}}">
                <input type="hidden" name="title" value="{{$product->title}}">
                <div class="card-body">
                    <label for="">Pricing :</label>
                
                    <div class="pricing clearfix" id="pricing">
                        @foreach ($prices as $price)
                        @php
                            $variant_code = explode(",",$price->variant_code);
                        @endphp
                        <div class="clearfix d-block" id="pricing_row">
                            <input type="hidden" name="pricing_id[]" value="{{$price->id}}" />
                            @foreach ($punits as $i => $punit)
                            @php
                                $unit_values = explode(",",$punit->value);
                            @endphp
                            <input type="hidden" class="unit" value="{{$punit->id}}">
                            <div class="col-md-2 col-xs-6 mb-2 pl-1 pr-1">
                                <small class="d-block">( {{$punit->Unit->name}} )</small>
                                <select required name="unit_{{$punit->id}}[]" class="form-control unit_{{$punit->id}}">
                                    <option value="">-- {{$punit->Unit->name}} --</option>
                                    @foreach ($unit_values as $value)
                                        @isset ($variant_code[$i])
                                            <option @if ($value == $variant_code[$i])
                                            selected 
                                            @endif value="{{$value}}">{{pu_val($value)->name}}</option>
                                        @else
                                            <option value="{{$value}}">{{pu_val($value)->name}}</option>
                                        @endisset
                                        
                                    @endforeach
                                </select>
                            </div>
                            @endforeach
                
                            <div class="col-md-1 col-xs-6 mb-2 pl-1 pr-1">
                                <small class="d-block">( Sale price )</small>
                                <input type="text" name="sale_price[]" id="sale_price" class="form-control" placeholder="Sale price" title="Sale price" required="" value="{{$price->sale_price}}" />
                            </div>
                            
                            <div class="col-md-1 col-xs-6 mb-2 pl-1 pr-1">
                                <small class="d-block">( Old price )</small>
                                <input type="text" name="old_price[]" id="old_price" class="form-control" placeholder="Old price ( Optional )" title="Old price ( Optional )" value="{{$price->old_price}}" />
                            </div>
                
                            <div class="col-md-2 col-xs-6 mb-2 pl-1 pr-1">
                                <small class="d-block">( Default )</small>
                                <select required="" name="feature[]" id="feature" class="form-control"  style="width: calc(100% - 69px); display: inline-block; float: left;">
                                    <option value="">default</option>
                                    <option @if ($price->feature == 1)
                                        selected
                                    @endif value="1">Yes</option>
                                    <option @if ($price->feature == 0)
                                        selected
                                    @endif value="0">No</option>
                                </select>

                                <div class="btn btn-group p-0" style="display: inline-block; float: right;">
                                    <button type="button" class="btn btn-sm btn-primary UnitAddBtn mr-1">+</button>
                                    <button type="button" class="btn btn-sm btn-danger UnitRemoveBtn">-</button>
                                </div>
                            </div>
                        </div>
                            
                        @endforeach

                        @if ($prices->count() == 0)
                        <div class="clearfix d-block" id="pricing_row">
                            <input type="hidden" name="pricing_id[]" value="" />
                            @foreach ($punits as $punit)
                            @php
                                $unit_values = explode(",",$punit->value);
                            @endphp
                            <input type="hidden" class="unit" value="{{$punit->id}}">
                            <div class="col-md-2 col-xs-6 mb-2 pl-1 pr-1">
                                <small class="d-block">( {{$punit->Unit->name}} )</small>
                                <select required name="unit_{{$punit->id}}[]" class="form-control unit_{{$punit->id}}">
                                    <option value="">-- {{$punit->Unit->name}} --</option>
                                    @foreach ($unit_values as $value)
                                        <option value="{{$value}}">{{pu_val($value)->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endforeach
                
                            <div class="col-md-1 col-xs-6 mb-2 pl-1 pr-1">
                                <small class="d-block">( Sale price )</small>
                                <input type="text" name="sale_price[]" id="sale_price" class="form-control" placeholder="Sale price" title="Sale price" required="" value="" />
                            </div>
                            
                            <div class="col-md-1 col-xs-6 mb-2 pl-1 pr-1">
                                <small class="d-block">( Old price )</small>
                                <input type="text" name="old_price[]" id="old_price" class="form-control" placeholder="Old price ( Optional )" title="Old price ( Optional )" value="" />
                            </div>
                
                            <div class="col-md-2 col-xs-6 mb-2 pl-1 pr-1">
                                <small class="d-block">( Default )</small>
                                <select required="" name="feature[]" id="feature" class="form-control"  style="width: calc(100% - 69px); display: inline-block; float: left;">
                                    <option value="">default</option>
                                    <option value="1">Yes</option>
                                    <option selected value="0">No</option>
                                </select>

                                <div class="btn btn-group p-0" style="display: inline-block; float: right;">
                                    <button type="button" class="btn btn-sm btn-primary UnitAddBtn mr-1">+</button>
                                    <button type="button" class="btn btn-sm btn-danger UnitRemoveBtn">-</button>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    
                    <div class="form-group row mt-4">
                        <label class="col-md-2 col-form-label">Delivery charge</label>
                        <div class="col-md-8">
                            <label style="display:inline-flex;align-items:center;gap:8px;font-weight:600;margin:7px 0 4px;cursor:pointer;">
                                <input type="checkbox" name="free_delivery" value="1" {{ $product->free_delivery ? 'checked' : '' }} style="width:18px;height:18px;">
                                এই product-এ Free delivery
                            </label>
                            <small class="d-block text-muted">
                                টিক না দিলে Website setting-এর delivery charge
                                (Inside {{ website()->delivery_inside }}৳ / Beside {{ website()->delivery_beside }}৳ / Outside {{ website()->delivery_outside }}৳)
                                প্রতি {{ website()->delivery_item_limit ?: 'অর্ডারে' }}{{ website()->delivery_item_limit ? ' পিসে একবার' : ' একবার' }} যোগ হবে। Free delivery product-এর পিস হিসাবে ধরা হয় না।
                            </small>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="Sell price" class="col-md-2 col-form-label">Advance <i class="text-danger">*</i></label>
                        <div class="col-md-8">
                            <input name="advance" required type="number" class="form-control" id="advance" placeholder="Only number" value="{{ $product->advance }}" >
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-2">Status <i class="text-danger">*</i></label>
                        <div class="col-md-8">
                            <div class="form-check">
                                <label class="radio-inline">
                                <input @if ($product->status=="Active") checked @endif type="radio" name="status" value="Active" >Active</label>
                                <label class="radio-inline">
                                <input @if ($product->status=="Inactive") checked @endif type="radio" name="status" value="Inactive"  >Inactive</label>
                            </div>
                        </div>
                    </div>
                
                    <div class="form-group row mt-4">
                        <div class="col-md-12">
                            @if ($prices->count() == 0)
                                <button type="submit" class="mb-2 btn btn-success">Finish</button>
                            @else
                                <button type="submit" class="mb-2 btn btn-success">Update / Finish</button>
                            @endif
                
                            <a href="{{ route('admin.product.edit',$product->id) }}" class="mb-2 btn btn-dark">Back</a>
                            <a href="{{ route('admin.product.create') }}" class="mb-2 btn btn-primary">New product posting</a>
                            <a href="{{ route('admin.product.index') }}" class="mb-2 btn btn-warning">Product list</a>
                        </div>
                    </div>
                </div>
                
            </form>
        </div>
      

    </div>
  </div>
    
@endsection

@push('js')
<script src="{{ asset('js/product_pricing.js') }}"></script>

@endpush