@extends('layouts.backend.app')

@section('title')
    {{$title}}
@stop

@section('content')
<div class="bg-title">
    <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6">
            <h4 class="box-title">{{$title}}</h4>
        </div>
        <div class="col-lg-6 col-sm-6 col-md-6 text-right">
            <button data-toggle="modal" data-target="#create" class="btn btn-primary btn-xs">Add Video</button>
        </div>

        <!-- Create Modal -->
        <div class="modal fade" id="create" role="dialog">
          <div class="modal-dialog">
            <div class="modal-content">
             <form action="{{ route('admin.video.store') }}" method="POST">
                 @csrf
              <div class="modal-header">
                <h4 class="modal-title">Add YouTube Video</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
              </div>
              <div class="modal-body">
                <div class="form-group">
                    <label for="title">Video Title (Optional)</label>
                    <input type="text" class="form-control" name="title" value="{{ old('title') }}" placeholder="e.g. How our pure honey is harvested">
                </div>

                <div class="form-group">
                    <label for="youtube_url">YouTube Video URL <i class="text-danger">*</i></label>
                    <input type="text" required class="form-control" name="youtube_url" value="{{ old('youtube_url') }}" placeholder="https://www.youtube.com/watch?v=... or https://youtu.be/...">
                    <small class="text-muted">Supports standard YouTube, youtu.be, Shorts, or Embed links.</small>
                </div>

                <div class="form-group">
                    <label for="serial">Serial</label>
                    <input type="number" class="form-control" name="serial" value="{{ old('serial', 0) }}" min="0" placeholder="0">
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select name="status" class="form-control">
                        <option value="1" selected>Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
              </div>
              <div class="modal-footer">
                    <button type="submit" class="btn btn-success btn-xs">SUBMIT</button>
              </div>
            </form>
            </div>
          </div>
        </div>
    </div>
</div>

<div class="mb-4">
    <div class="white-box">
        <div class="table-responsive">
              <table class="table table-bordered">
                  <thead>
                  <tr>
                      <th width="5%">SL</th>
                      <th width="20%">Thumbnail</th>
                      <th width="25%">Title</th>
                      <th width="25%">YouTube Link</th>
                      <th width="8%">Serial</th>
                      <th width="7%">Status</th>
                      <th width="10%" class="text-center">Action</th>
                  </tr>
                  </thead>
                  <tbody>
                      @forelse($videos as $key => $video)
                          <tr>
                              <td>{{ $key + 1 }}</td>
                              <td>
                                <img class="img-responsive" width="160" style="border-radius: 4px;" src="https://img.youtube.com/vi/{{ $video->youtube_id }}/hqdefault.jpg" alt="{{ $video->title }}">
                              </td>
                              <td>{{ $video->title ?: '-' }}</td>
                              <td style="word-break: break-all;">
                                <a href="{{ $video->youtube_url }}" target="_blank" rel="noopener">{{ $video->youtube_url }}</a>
                              </td>
                              <td>{{ $video->serial }}</td>
                              <td>
                                @if ($video->status)
                                    <span class="badge badge-success">Active</span>
                                @else
                                    <span class="badge badge-secondary">Inactive</span>
                                @endif
                              </td>
                              <td class="text-center">
                                    <button type="button" class="btn btn-warning btn-xs" data-toggle="modal" data-target="#edit_{{$key}}"><i class="fa fa-pencil"></i></button>

                                  <button class="btn btn-danger btn-xs" type="button" onclick="deleteData({{ $video->id }})">
                                      <i class="fa fa-trash"></i>
                                  </button>
                                  <form id="delete-form-{{ $video->id }}" action="{{ route('admin.video.destroy', $video->id) }}" method="POST" style="display: none;">
                                      @csrf
                                      @method('DELETE')
                                  </form>
                              </td>
                          </tr>

            <!-- Edit Modal -->
            <div class="modal fade" id="edit_{{$key}}" role="dialog">
              <div class="modal-dialog">
                <div class="modal-content">
                 <form action="{{ route('admin.video.update', $video->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                  <div class="modal-header">
                    <h4 class="modal-title">Edit YouTube Video</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                  </div>
                  <div class="modal-body">
                    <div class="form-group">
                        <label>Title (Optional)</label>
                        <input type="text" class="form-control" name="title" value="{{ $video->title }}" placeholder="Video title">
                    </div>

                    <div class="form-group">
                        <label>YouTube Video URL <i class="text-danger">*</i></label>
                        <input type="text" required class="form-control" name="youtube_url" value="{{ $video->youtube_url }}" placeholder="https://www.youtube.com/watch?v=...">
                    </div>

                    <div class="form-group">
                        <label>Serial</label>
                        <input type="number" class="form-control" name="serial" value="{{ $video->serial }}" min="0">
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="1" {{ $video->status ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ !$video->status ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                  </div>
                  <div class="modal-footer">
                        <button type="submit" class="btn btn-primary m-t-15 waves-effect">UPDATE</button>
                  </div>
                </form>
                </div>
              </div>
            </div>
                      @empty
                          <tr>
                              <td colspan="7" class="text-center text-muted">No videos added yet. Click "Add Video" to upload a YouTube video.</td>
                          </tr>
                      @endforelse
                  </tbody>
              </table>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="{{ asset('js/sweetalert2.all.js') }}"></script>
<script type="text/javascript">
    function deleteData(id) {
        swal({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!',
            confirmButtonClass: 'btn btn-success',
            cancelButtonClass: 'btn btn-danger',
            buttonsStyling: false,
            reverseButtons: true
        }).then((result) => {
            if (result.value) {
                document.getElementById('delete-form-'+id).submit();
            }
        })
    }
</script>
@endpush
