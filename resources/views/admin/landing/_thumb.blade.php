<div style="display:inline-block;position:relative;margin:4px">
    <img src="{{ Storage::disk('public')->url('landing/'.$img->path) }}" style="height:90px;border:1px solid #ddd">
    <button type="submit" form="del-img-{{ $img->id }}" class="btn btn-danger btn-xs" style="position:absolute;top:0;right:0" onclick="return confirm('Delete image?')">&times;</button>
</div>
