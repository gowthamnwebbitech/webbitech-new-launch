<?php

namespace App\Http\Controllers;

use App\Models\PageCategory;
use Illuminate\Http\Request;

class PageCategoryController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function view()
    {
        $client_details = PageCategory::where('page_type', 1)->latest()->get();
        return view('admin.branches', compact('client_details'));
    }
    
    public function price_view()
    {
        $client_details = PageCategory::where('page_type', 2)->latest()->get();
        return view('admin.price_view', compact('client_details'));
    }
    
    public function category_view()
    {
        $client_details = PageCategory::where('page_type', 3)->latest()->get();
        return view('admin.category', compact('client_details'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        
        $banner_image1 = "";
        $image1 = $request->catogery_image;
        if ($image1) {
            $banner_image1 = time().'banner.'.$image1->extension();  
            $image1->move(public_path('banner_image'), $banner_image1);
        }
        elseif ($request->old_image)
        {
            $banner_image1 = $request->old_image;
        }
        
        if ($request->conference_id) {
            $pages               = PageCategory::find($request->conference_id);
        }
        else
        {
            $pages               = new PageCategory();
        }
        $pages->name             = $request->name;
        $pages->page_type        = $request->page_type;
        $pages->slug             = $request->slug;
        $pages->description      = $request->description;
        $pages->meta_title       = $request->meta_title;
        $pages->meta_description = $request->meta_description;
        $pages->meta_keyword     = $request->meta_keyword;
        $pages->catogery_image   = $banner_image1;
        $pages->status           = $request->fld_status;

        if ($pages->save()) {
            if ($request->conference_id) {
                return redirect()->back()->with('warning', 'Category Updated Successfully');
            }
            return redirect()->back()->with('success', 'Category Added Successfully');
        }
        else
        {
            return redirect()->back()->with('error', 'Something Wrong');
        }
    }

    public function edit(Request $request)
    {

        $pages                      = PageCategory::find($request->id);
        $image_url                  = url('/public/banner_image').'/'.$pages->catogery_image;
        $data['name']               = $pages->name;
        $data['slug']               = $pages->slug;
        $data['fld_status']         = $pages->status;
        $data['image_url']          = $image_url;
        $data['old_image']          = $pages->catogery_image;
        $data['editor1']            = $pages->description;
        $data['meta_title']         = $pages->meta_title;
        $data['meta_description']   = $pages->meta_description;
        $data['meta_keyword']       = $pages->meta_keyword;
        $data['conference_id']      = $request->id;

        return $data;
    }

    public function delete($id)
    {
        $pages                  = PageCategory::find($id);
        if ($pages->delete()) {
            return redirect()->back()->with('error', 'Category Deleted Successfully');
        }
        else
        {
            return redirect()->back()->with('error', 'Something Wrong');
        }
    }

}
