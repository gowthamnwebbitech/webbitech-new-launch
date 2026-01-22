<?php

namespace App\Http\Controllers;

use App\Models\Pricing;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function view()
    {
        $client_details = Pricing::latest()->get();
        return view('admin.pricing', compact('client_details'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        

        if ($request->conference_id) {
            $pages          = Pricing::find($request->conference_id);
        }
        else
        {
            $pages          = new Pricing();
        }
        $pages->name        = $request->name;
        $pages->category_id = $request->category_id;
        $pages->content     = $request->content;
        $pages->link        = $request->link;
        $pages->status      = $request->fld_status;

        if ($pages->save()) {
            if ($request->conference_id) {
                return redirect()->back()->with('warning', 'Pricing Updated Successfully');
            }
            return redirect()->back()->with('success', 'Pricing Added Successfully');
        }
        else
        {
            return redirect()->back()->with('error', 'Something Wrong');
        }
    }

    public function edit(Request $request)
    {

        $pages                      = Pricing::find($request->id);
        $data['name']               = $pages->name;
        $data['link']               = $pages->link;
        $data['content']            = $pages->content;
        $data['category_id']        = $pages->category_id;
        $data['fld_status']         = $pages->status;
        $data['conference_id']      = $request->id;

        return $data;
    }

    public function delete($id)
    {
        $pages                  = Pricing::find($id);
        if ($pages->delete()) {
            return redirect()->back()->with('error', 'Pricing Deleted Successfully');
        }
        else
        {
            return redirect()->back()->with('error', 'Something Wrong');
        }
    }
}
