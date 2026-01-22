<?php

namespace App\Http\Controllers;

use App\Models\PortFolio;
use File;
use Illuminate\Http\Request;

class PortFolioController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function view()
    {
        $category_id = '';
        if(request('category_id') && request('category_id')!='')
        {
            $category_id = request('category_id');
            $client_details = PortFolio::where('category_id', $category_id)->latest()->get();
          
        }
        else
        {
            $client_details = PortFolio::latest()->get();
        }
        
        return view('admin.portfolio', compact('client_details', 'category_id'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        
        $banner_image1 = "";
        if ($request->product_image) {
            $image1 = $request->product_image;
            $banner_image1 = time().'banner.'.$image1->extension();  
            $image1->move(public_path('banner_image'), $banner_image1);
            
            if (isset($request->old_image) && $request->old_image) {
                $filePath = public_path('banner_image/').$request->old_image;
                if(File::exists($filePath))
                {
                    File::delete($filePath);
                }
            }
            
        }
        elseif (isset($request->old_image) && $request->old_image) {
            $banner_image1 = $request->old_image;
        }

        if ($request->conference_id) {
            $pages          = PortFolio::find($request->conference_id);
        }
        else
        {
            $pages          = new PortFolio();
        }
        $pages->category_id = $request->category_id;
        $pages->client_name = $request->client_name;
        $pages->link        = $request->link;
        $pages->order_by    = $request->order_by;
        $pages->image       = $banner_image1;
        $pages->status      = $request->fld_status;

        if ($pages->save()) {
            if ($request->conference_id) {
                return redirect()->back()->with('warning', 'PortFolio Updated Successfully');
            }
            return redirect()->back()->with('success', 'PortFolio Added Successfully');
        }
        else
        {
            return redirect()->back()->with('error', 'Something Wrong');
        }
    }

    public function edit(Request $request)
    {

        $pages                      = PortFolio::find($request->id);
        $image_url                  = url('/public/banner_image').'/'.$pages->image;
        $data['client_name']        = $pages->client_name;
        $data['link']               = $pages->link;
        $data['category_id']        = $pages->category_id;
        $data['image']              = $image_url;
        $data['old_image']          = $pages->image;
        $data['order_by']           = $pages->order_by;
        $data['fld_status']         = $pages->status;
        $data['conference_id']      = $request->id;

        return $data;
    }

    public function delete($id)
    {
        $pages                  = PortFolio::find($id);
        if ($pages->delete()) {
            return redirect()->back()->with('error', 'PortFolio Deleted Successfully');
        }
        else
        {
            return redirect()->back()->with('error', 'Something Wrong');
        }
    }
}
