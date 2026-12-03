<form action="{{ route('filter') }}" method="get">
    <input type="hidden" name="cat" value="{{$cat->id}}">
    <span class="lc-close"><i class="material-icons" aria-hidden="true">close</i></span>
    <div class="filters">
        @foreach ($units as $punit)
        <div class="filter-group ws-box show" data-group-type="status">
            <div class="label">
                <span>{{$punit->Unit->name}}</span>
            </div>
            <div class="items">
                @foreach (filter_unit_val($all_product_id,$punit->unit_id) as $data)
                  <label class="filter">
                      <input type="checkbox" @if (isset($fltr_unitv))
                        @foreach ($fltr_unitv as $puvid)
                            @if ($puvid==$data->id) checked @endif
                        @endforeach
                        @endif name="unitv[]" value="{{$data->id}}" />
                      <span>{{$data->name}}</span>
                  </label>
                @endforeach
            </div>
        </div>
        @endforeach

        @if ($brands && $brands->count()>0)
            <div class="filter-group ws-box show" data-group-type="status">
                <div class="label">
                    <span>Brands</span>
                </div>
                <div class="items">
                    @foreach ($brands as $brand)
                      <label class="filter">
                          <input @if (isset($fltr_brand))
                               @foreach ($fltr_brand as $c_id)
                                 @if ($c_id==$brand->id) checked @endif
                               @endforeach
                             @endif type="checkbox" name="brand[]" value="{{$brand->id}}" />
                          <span>{{$brand->name}}</span>
                      </label>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="filter-group ws-box show">
            <div class="label">
                <span>Filter By Price</span>
            </div>
            <div class="items">
                <div class="form-group clearfix">
                  <input type="number" name="min" style="width: 49%;float: left;" class="form-control" placeholder="Min" min="1" id="" value="{{$min}}">
                  <input type="number" name="max" style="width: 49%;float: right;" class="form-control mt-0" placeholder="Max" min="1" id="" value="{{$max}}">
                </div>
                <div class="filter-price-action">
                    <button style="margin-top: 10px;" class="btn btn-dark btn-filter btn-rounded mt-3" title="Filter" type="submit"><span>Filter</span></button>
                </div>
            </div>
        </div>
    </div>
</form>
