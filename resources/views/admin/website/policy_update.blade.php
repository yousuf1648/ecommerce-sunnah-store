@extends('layouts.backend.app')

@section('title','Update policy')

@push('css')
  <script src="{{asset('js/plugins/ckeditor/ckeditor.js')}}"></script>
@endpush

@section('content')
<div class="col-lg-10 col-md-12 col-lg-offset-1">
  <div class="card mb-4 mt-4">
      <div class="card-header">
        Update policy
      </div>
      <div class="card-body">
        <form action="{{ route('admin.policy.update',$policy->id) }}" method="POST" >
          @csrf
          @method('PUT')
          <div class="form-group">
              <div>
                <label for="name">Name <i class="text-danger">*</i></label>
              </div>
              <div>
                  <input type="text" required class="form-control" name="name" value="{{ $policy->name }}"  placeholder="Max 100 word.">
              </div>
          </div>

          <div class="form-group">
              <div>
                <label for="name">Slug <i class="text-danger">*</i></label>
              </div>
              <div>
                  <input type="text" required class="form-control" name="slug" value="{{ $policy->slug }}"  placeholder="Max 100 word.">
              </div>
          </div>

          <div class="form-group">
              <div>
                <label for="name">Description</label>
              </div>
              <div>
                  <textarea name="description" id="description" class="form-control" rows="10">{{ $policy->description }}</textarea>
              </div>
          </div>
          <!-- /.box-body -->

          <div class="form-group">
              <div>
                  <div class="ui buttons">
                      <button type="submit" class="btn btn-success btn-xs">UPDATE</button>

                  </div>
              </div>
          </div>
        </form>
      </div>
  </div>
</div>
    
@endsection

@push('js')
<script>
  CKEDITOR.replace('description')
</script>
@endpush