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
            <button data-toggle="modal" data-target="#create" class="btn btn-primary btn-xs">{{$title}} Posting</button>
        </div>
        <!-- Create Modal -->
        <div class="modal fade" id="create" role="dialog">
          <div class="modal-dialog">
          
            <!--Create Modal content-->
            <div class="modal-content">
             <form action="{{ route('admin.value_post') }}" method="POST">
                @csrf

                <input type="hidden" name="unit_id" value="{{$unit->id}}">
              <div class="modal-header">
                <h4 class="modal-title">Register {{$title}}</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
              </div>
              <div class="modal-body">

                <div class="form-group">
                    <label for="name">{{$title}} <i class="text-danger">*</i></label>
                    <input type="text" required class="form-control" name="name" value=""  placeholder="Name">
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
                        <th width="10%" >SL</th>
                        <th width="45%" >{{$title}}</th>
                        <th width="10%" >Action</th>
                    </tr>
                </thead>
                <tbody>
                  @foreach($values as $key=>$value)
                      <tr>
                          <td>{{ $key + 1 }}</td>
                          <td>{{ $value->name }}</td>
                          <td class="text-center">
                              <!-- Trigger the edit modal with a button -->
                                <button type="button" class="btn btn-warning btn-xs" data-toggle="modal" data-target="#edit_{{$key}}"><i class="fa fa-pencil"></i></button>
                          </td>
                          
                      </tr>
                  <!-- edit Modal -->
                  <div class="modal fade" id="edit_{{$key}}" role="dialog">
                    <div class="modal-dialog">
                    
                      <!--Edit Modal content-->
                      <form action="{{ route('admin.value_update') }}" method="POST" >
                          @csrf
                          <input type="hidden" name="id" value="{{$value->id}}">
                          <input type="hidden" name="unit_id" value="{{$unit->id}}">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h4 class="modal-title">Update {{$title}}</h4>
                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                          <div class="form-group">
                              <label for="name">{{$title}} <i class="text-danger">*</i></label>
                              <input type="text" required class="form-control" name="name" value="{{$value->name}}"  placeholder="Name">
                          </div>

                        </div>
                        <div class="modal-footer">
                              <button type="submit" class="btn btn-success btn-xs">Update</button>
                                                                                        
                        </div>
                      </div>
                      </form>
                      
                    </div>
                  </div>
                  @endforeach

                </tbody>
                
            </table>
            {{$values->onEachSide(2)->links()}}
        </div>
    </div>
</div>

    
@endsection

@push('js')

@endpush