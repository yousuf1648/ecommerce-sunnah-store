<?php

namespace App\Http\Controllers\Admin;

use App\Video;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class VideoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $videos = Video::orderBy('serial', 'asc')->orderBy('id', 'desc')->get();
        $title = 'Video Gallery';
        return view('admin.website.video', compact('videos', 'title'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'youtube_url' => 'required|string|max:500',
            'title' => 'nullable|string|max:255',
            'serial' => 'nullable|numeric',
        ]);

        $youtubeId = Video::extractYoutubeId($request->youtube_url);
        if (!$youtubeId) {
            Toastr::error('Please enter a valid YouTube video URL.', 'Invalid URL');
            return redirect()->back()->withInput();
        }

        $video = new Video();
        $video->title = $request->title;
        $video->youtube_url = $request->youtube_url;
        $video->youtube_id = $youtubeId;
        $video->serial = $request->serial ?? 0;
        $video->status = $request->has('status') ? (bool) $request->status : true;
        $video->save();

        Toastr::success('Video Successfully Saved', 'Success');
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Video  $video
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Video $video)
    {
        $this->validate($request, [
            'youtube_url' => 'required|string|max:500',
            'title' => 'nullable|string|max:255',
            'serial' => 'nullable|numeric',
        ]);

        $youtubeId = Video::extractYoutubeId($request->youtube_url);
        if (!$youtubeId) {
            Toastr::error('Please enter a valid YouTube video URL.', 'Invalid URL');
            return redirect()->back()->withInput();
        }

        $video->title = $request->title;
        $video->youtube_url = $request->youtube_url;
        $video->youtube_id = $youtubeId;
        $video->serial = $request->serial ?? 0;
        $video->status = $request->has('status') ? (bool) $request->status : true;
        $video->save();

        Toastr::success('Video Successfully Updated!', 'Success');
        return redirect()->back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Video  $video
     * @return \Illuminate\Http\Response
     */
    public function destroy(Video $video)
    {
        $video->delete();

        Toastr::success('Video Successfully Deleted', 'Success');
        return redirect()->back();
    }
}
