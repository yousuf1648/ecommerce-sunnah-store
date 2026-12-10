@extends('layouts.backend.app')

@section('title')
  {{$title}}
@stop

@push('css')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{asset('css/select2.min.css')}} ">
@endpush

@section('content')
<form action="{{ route('admin.product.update',$product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
  <div class="row">
    <div class="col-sm-12">
      <div class="card mb-4 mt-4">
          <div class="card-header">
            <i class="fas fa-chart-area mr-1"></i>Product Information
          </div>
          <div class="card-body">

              <div class="form-group row">
                  <label for="title" class="col-md-3 col-form-label">Product Title <i class="text-danger">*</i></label>
                  <div class="col-md-9">
                      <input name="title" type="text" required class="form-control" id="name" placeholder="Max 150 word." value="{{ $product->title }}" >
                  </div>
              </div>

              <div class="form-group row">
                <label for="title" class="col-md-3 col-form-label">Slug <i class="text-danger">*</i></label>
                <div class="col-md-9">
                    <input name="slug" type="text" required class="form-control" placeholder="Max 150 word & must be unique." maxlength="150" value="{{ $product->slug }}" >
                </div>
              </div>

              <div class="form-group row">
                  <div class="col-md-3">
                    <label for="name">Eng ( Optional )</label>
                  </div>
                  <div class="col-md-9">
                      <input type="text" class="form-control" name="eng" value="{{ $product->eng }}"  placeholder="Max 200 word.">
                  </div>
              </div>

              <div class="form-group row">
                <div class="col-md-3">
                  <label for="name">SKU ( Optional )</label>
                </div>
                <div class="col-md-9">
                    <input type="text" class="form-control" name="sku" value="" maxlength="100"  placeholder="Enter sku number" value="{{ $product->sku }}">
                </div>
              </div>

              <div class="form-group row">
                  <label class="col-sm-3 col-form-label">Product Category <i class="text-danger"> *</i> </label>
                  <div class="col-sm-9">
                      <select required name="category_id" id="category_id" class="form-control select2" style="width: 100%;">
                        <option value="">-- Select Category --</option>
                        @foreach ($categorys as $category)
                          <option @if ($category->id==$product->category_id)
                              selected
                          @endif value="{{$category->id}}">{{$category->name}}</option>
                          @foreach (sub_category($category->id) as $category)
                              <option @if ($category->id==$product->category_id)
                              selected
                          @endif value="{{$category->id}}">&emsp;|-- {{$category->name}}</option>
                              @foreach (sub_category($category->id) as $category)
                                  <option @if ($category->id==$product->category_id)
                              selected
                          @endif value="{{$category->id}}">&emsp;&emsp;|-- {{$category->name}}</option>
                              @endforeach

                          @endforeach
                        @endforeach



                      </select>
                  </div>
              </div>

              @foreach (units() as $unit)
                <div class="form-group row">
                    <label for="Colour" class="col-md-3 col-form-label">{{$unit->name}} ( Optional )</label>
                    <div class="col-md-9">
                        <select name="unit_{{$unit->id}}[]" class="form-control select2" data-placeholder="Select Colours"  multiple style="width: 100%;" >
                            <option value="">-- Select {{$unit->name}} --</option>
                            @foreach(unit_values($unit->id) as $key=>$data)
                            @if(product_unit_arr($product->id,$unit->id)!=null)
                              <option @foreach (product_unit_arr($product->id,$unit->id) as $item)
                                  @if ($item == $data->id) selected @endif
                              @endforeach value="{{$data->id}}">{{$data->name}}</option>
                            @else
                              <option value="{{$data->id}}">{{$data->name}}</option>
                            @endisset
                            @endforeach
                        </select>
                    </div>
                </div>
              @endforeach

              <div class="form-group row">
                  <label class="col-md-3 col-form-label">Brand ( Optional )</label>
                  <div class="col-md-9">
                      <select name="brand_id" id="brand_id" class="form-control select2">
                        <option value="">--None--</option>
                        @foreach ($brands as $c_brand)
                          <option @if ($c_brand->id==$product->brand_id)
                              selected
                          @endif value="{{$c_brand->id}}">{{$c_brand->name}}</option>
                        @endforeach

                      </select>
                  </div>
              </div>

              <div class="form-group row">
                  <label for="Photo" class="col-md-3 col-form-label">Main Photo (700x700px) <i class="text-danger">*</i></label>
                  <div class="col-md-9">
                      <img src="{{ Storage::disk('public')->url('product/'.$product->cover_photo) }}" class="img-responsive" style="height: 100;width: 80px; margin-bottom: 3px;" alt="">

                      <input type="file" name="cover_photo"  >
                  </div>
              </div>

              <div class="form-group row">
                  <label for="Photo" class="col-md-3 col-form-label">More Photo (700x700px) </label>
                  <div class="col-md-9">
                      <div class="row">
                        @php
                          $post_image = explode("|",$product->others_photo);
                        @endphp
                        @foreach($post_image as $key=>$image)
                          <div class="col-md-2 col-sm-2 col-md-4">
                            <img src="{{ Storage::disk('public')->url('product/'.$image) }}" class="img-responsive" height="50" width="auto" style="margin-bottom: 3px;" alt="">
                          </div>
                        @endforeach
                      </div>
                      <input type="file" name="others_photo[]" multiple >
                  </div>
              </div>

              <div class="form-group">
                  <label>Short Description ( Optional )</label>
                  <textarea id="short_description" name="short_description" rows="7" class="form-control" placeholder="Short Description">{{ $product->short_description }}</textarea>
              </div>

              <div class="form-group">
                  <label>Product Description ( Optional )</label>
                  <textarea id="long_description" name="long_description" rows="7" class="form-control" placeholder="About Products">{{ $product->long_description }}</textarea>
              </div>

              <div class="form-group row">
                  <label for="Meta description" class="col-md-3 col-form-label">Meta description ( Optional )</label>
                  <div class="col-md-9">
                      <textarea id="meta_description" name="meta_description" rows="5" class="form-control" placeholder="Meta description">{{ $product->meta_description }}</textarea>
                  </div>
              </div>

              <div class="form-group row">
                  <label for="Meta description" class="col-md-3 col-form-label">Meta Keyword ( Optional )</label>
                  <div class="col-md-9">
                      <textarea id="meta_keyword" name="meta_keyword" rows="3" class="form-control" placeholder="Meta Keyword">{{ $product->meta_keyword }}</textarea>
                  </div>
              </div>

              <div class="form-group row">
                <label class="col-md-3 col-form-label">Condition  <i class="text-danger">*</i></label>
                <div class="col-md-9">
                    <select name="condition" required id="condition" class="form-control select2">
                      <option value="">--Select One--</option>
                      <option @if ($product->condition=="new") selected @endif value="new">new</option>
                      <option @if ($product->condition=="used") selected @endif value="used">used</option>
                    </select>
                </div>
            </div>

              <div class="form-group row">
                  <div class="col-md-3">
                    <label for="name">Allow ( Optional )</label>
                  </div>
                  <div class="col-md-9">
                      <input @if ($product->featured==1) checked @endif type="checkbox" name="featured" value="1">
                      <label> Featured</label><br>
                      <input @if ($product->new==1) checked @endif type="checkbox" name="new" value="1">
                      <label> New</label><br>
                      <input @if ($product->trending==1) checked @endif type="checkbox" name="trending" value="1">
                      <label> Trending</label><br>
                      <input @if ($product->best_seller==1) checked @endif type="checkbox" name="best_seller" value="1">
                      <label> Best Seller</label><br>
                      <input @if ($product->offer==1) checked @endif type="checkbox" name="offer" value="1">
                      <label> Offer</label><br>
                  </div>
              </div>

              <div class="form-group row">
                <label class="col-sm-3">Availability <i class="text-danger">*</i></label>
                <div class="col-md-9">
                    <div class="form-check">
                        <label class="radio-inline">
                        <input @if ($product->availability=="In stock") checked @endif type="radio" name="availability" value="In stock"  checked="checked" >In stock </label>
                        <label class="radio-inline">
                        <input @if ($product->availability=="Out of stock") checked @endif type="radio" name="availability" value="Out of stock"  >Out of stock</label>
                    </div>
                </div>
              </div>

              <div class="form-group row">
                <label class="col-xs-3">Stock quantity</label>
                <div class="col-xs-9">
                    <input type="number" min="0" name="stock" class="form-control" value="{{ old('stock', $product->stock) }}" placeholder="খালি রাখলে স্টক গণনা হবে না">
                    <small class="text-muted">সংখ্যা দিলে প্রতিটি অর্ডারে স্টক কমবে, বাতিল/ফেরত হলে আবার যোগ হবে; ০ হলে নিজে থেকে "Out of stock" হবে।</small>
                </div>
              </div>

              <div class="form-group mt-5">
                  <button type="submit" class="btn btn-success">Update / Next</button>
                  <a href="javascript:void()" onclick="history.back()" class="btn btn-dark">Back</a>
              </div>
          </div>
      </div>

    </div>
  </div>
</form>

@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
$(document).ready(function() {
    $('#short_description').summernote({
        placeholder: 'Write your content here...',
        tabsize: 2,
        height: 400,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'video']], // picture অপশনটি নিশ্চিত করুন
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        videoAttributes: {
            width: '100%',
            height: '400'
        },
    });
    $('#long_description').summernote({
        placeholder: 'Write your content here...',
        tabsize: 2,
        height: 400,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']], // picture অপশনটি নিশ্চিত করুন
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        videoAttributes: {
            width: '100%',
            height: '400'
        },
        callbacks: {
            // ইমেজ আপলোড করার সময় এটি কল হবে
            onImageUpload: function(files) {
                uploadFile(files[0]);
            },
            // ইমেজ ডিলিট করলে সার্ভার থেকেও ডিলিট হবে
            onMediaDelete : function(target) {
                deleteFile(target[0].src);
            }
        }
    });

    // ফাইল আপলোড ফাংশন
    function uploadFile(file) {
        let data = new FormData();
        data.append("image", file);
        data.append("_token", "{{ csrf_token() }}");

        $.ajax({
            url: "{{ route('admin.editor_image_upload') }}", // রাউটটি চেক করুন
            cache: false,
            contentType: false,
            processData: false,
            data: data,
            type: "POST",
            success: function(url) {
                // সার্ভার থেকে প্রাপ্ত URL টি এডিটরে ইনসার্ট করবে
                $('#long_description').summernote("insertImage", url);
            },
            error: function(data) {
                console.log(data);
                alert("Image upload failed!");
            }
        });
    }

    // ফাইল ডিলিট ফাংশন
    function deleteFile(src) {
        $.ajax({
            data: {src : src, _token: "{{ csrf_token() }}"},
            type: "POST",
            url: "{{ route('admin.editor_delete_image') }}",
            cache: false,
            success: function(response) {
                console.log("Deleted: " + response);
            }
        });
    }
});
</script>
<script>
    $('.select2').select2()
</script>
<script src="{{asset('js/select2.full.min.js')}} "></script>
@endpush
