@extends('layouts.backend.app')

@section('title')
    {{$title}}
@stop

@push('css')

@endpush

@section('content')
<div class="bg-title">
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6"> 
            <h4 class="box-title">{{$title}}</h4>
        </div>
        <div class="col-lg-6 col-sm-6 col-md-6 text-right">
            <button data-toggle="modal" data-target="#create" class="btn btn-primary btn-xs">Register brand</button>
        </div>
        <!-- Create Modal -->
        <div class="modal fade" id="create" role="dialog">
          <div class="modal-dialog">
          
            <!--Create Modal content-->
            <div class="modal-content">
             <form action="{{ route('admin.brand.store') }}" method="POST" enctype="multipart/form-data">
                 @csrf

              <div class="modal-header">
                <h4 class="modal-title">Register brand</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
              </div>
              <div class="modal-body">
                
                <div class="form-group">
                    <label>Name <i class="text-danger"> *</i></label>
                    <input required type="text" class="form-control" id="name" name="name"  placeholder="Max 100 word.">
                </div>

                <div class="form-group">
                    <label>Slug <i class="text-danger"> *</i></label>
                    <input required type="text" class="form-control" id="slug" name="slug"  placeholder="Max 100 word & must be unique.">
                </div>

                <div class="form-group">
                    <label>Order <i class="text-danger"> *</i></label>
                    <input required type="number" class="form-control" id="serial" name="serial"  placeholder="Order" value="1" min="1">
                </div>

                <div class="form-group">
                    <label for="name">Image</label>
                    <input type="file" name="image">
                </div>

                <div class="form-group">
                    <input type="checkbox" name="feature" value="1">
                    <label> Feature</label><br>
                </div>

              </div>
              <div class="modal-footer">
                    <button type="submit" class="btn btn-success btn-xs">Submit</button>
                                                                              
              </div>
            </form>
            </div>
            
          </div>
        </div> {{-- model end --}}
    </div>
    <!-- /.col-lg-12 -->
</div>

<div class="mb-4">
    <div class="white-box">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th width="5%">SL</th>
                        <th width="10%">Image</th>
                        <th width="10%">Serial</th>
                        <th width="30%">Name</th>
                        <th width="30%">Slug</th>
                        <th width="5%">Feature</th>
                        <th width="6%">Action</th>
                    </tr>
                </thead>
                <tbody>
                  @foreach($brands as $key=>$brand)
                      <tr>
                          <td>{{ $key + 1 }}</td>
                          <td>
                            <img class="img-responsive" width="30px" height="30px" style="border-radius: 100%;" src="@if ($brand->image=='default.png')
                            ../../../images/default.png
                            @else
                                {{ Storage::disk('public')->url('brand/'.$brand->image) }}
                            @endif" alt="">
                          </td>
                          <td>{{ $brand->serial }}</td>
                          <td>{{ $brand->name }}</td>
                          <td>{{ $brand->slug }}</td>
                          <td>{{ $brand->feature }}</td>
                          <td class="text-center">
                              <button type="button" class="btn btn-warning btn-xs" data-toggle="modal" data-target="#edit_{{$key}}" title="Add to clint"><i class="fa fa-pencil"></i></button>
                          </td>
                      </tr>
                  <!-- edit Modal -->
                  <div class="modal fade" id="edit_{{$key}}" role="dialog">
                    <div class="modal-dialog">
                    
                      <!--Edit Modal content-->
                      <form action="{{ route('admin.brand.update',$brand->id) }}" method="POST" enctype="multipart/form-data" >
                          @csrf
                          @method('PUT')
                      <div class="modal-content">
                        <div class="modal-header">
                          <h4 class="modal-title">Update brand</h4>
                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">

                          <div class="form-group">
                              <label>Name <i class="text-danger"> *</i></label>
                              <input required type="text" class="form-control" id="name" name="name"  placeholder="Max 100 word." value="{{ $brand->name }}">
                          </div>

                          <div class="form-group">
                              <label>Slug <i class="text-danger"> *</i></label>
                              <input required type="text" class="form-control" id="slug" name="slug"  placeholder="Max 100 word & must be unique." value="{{ $brand->slug }}">
                          </div>

                          <div class="form-group">
                              <label>Order <i class="text-danger"> *</i></label>
                              <input required type="number" class="form-control" id="serial" name="serial"  placeholder="Order" value="{{ $brand->serial }}" min="1">
                          </div>

                          <div class="form-group">
                              <label for="name">Image</label>
                              <img class="img-responsive" width="100px" height="100px" style="border-radius: 5px;margin-bottom: 5px;" src="{{ Storage::disk('public')->url('brand/'.$brand->image) }}" alt="">
                              <input type="file" name="image">
                          </div>

                          <div class="form-group">
                              <input @if ($brand->feature==1) checked @endif type="checkbox" name="feature" value="1">
                              <label> Feature</label><br>
                          </div>

                        </div>
                        <div class="modal-footer">
                              <button type="submit" class="btn btn-success btn-xs">Submit</button>
                                                                                        
                        </div>
                      </div>
                      </form>
                      
                    </div>
                  </div>
                  @endforeach

                </tbody>
                
            </table>
            {{$brands->onEachSide(2)->links()}}
        </div>
    </div>
</div>

    
@endsection

@push('js')

@endpush