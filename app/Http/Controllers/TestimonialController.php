<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function view()
    {
        $client_details = Testimonial::latest()->get();
        return view('admin.testimonials', compact('client_details'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        
        $banner_image1 = "";
        if ($request->product_image) {
            $image1 = $request->product_image;
            $banner_image1 = time().'banner.'.$image1->extension();  
            $image1->move(public_path('banner_image'), $banner_image1);
        }
        elseif (isset($request->old_image) && $request->old_image) {
            $banner_image1 = $request->old_image;
        }

        if ($request->conference_id) {
            $pages          = Testimonial::find($request->conference_id);
        }
        else
        {
            $pages          = new Testimonial();
        }
        $pages->name        = $request->name;
        $pages->category_id = $request->category_id;
        $pages->content     = $request->content;
        $pages->image       = $banner_image1;
        $pages->status      = $request->fld_status;

        if ($pages->save()) {
            if ($request->conference_id) {
                return redirect()->back()->with('warning', 'Testimonial Updated Successfully');
            }
            return redirect()->back()->with('success', 'Testimonial Added Successfully');
        }
        else
        {
            return redirect()->back()->with('error', 'Something Wrong');
        }
    }

    public function edit(Request $request)
    {

        $pages                      = Testimonial::find($request->id);
        $image_url                  = url('/public/banner_image').'/'.$pages->image;
        $data['name']               = $pages->name;
        $data['content']            = $pages->content;
        $data['category_id']        = $pages->category_id;
        $data['image']              = $image_url;
        $data['old_image']          = $pages->image;
        $data['fld_status']         = $pages->status;
        $data['conference_id']      = $request->id;

        return $data;
    }

    public function delete($id)
    {
        $pages                  = Testimonial::find($id);
        if ($pages->delete()) {
            return redirect()->back()->with('error', 'Testimonial Deleted Successfully');
        }
        else
        {
            return redirect()->back()->with('error', 'Something Wrong');
        }
    }

}
