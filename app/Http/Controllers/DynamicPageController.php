<?php

namespace App\Http\Controllers;

use App\Models\DynamicPage;
use App\Models\PageCategory;
use App\Models\PageDetails;
use App\Models\FAQ;
use App\Models\WhatWe;
use Illuminate\Support\Facades\Http;
use PDF;
use File;
use Excel;
use DB;
use App\Imports\ImportClients;
use App\Exports\BookExport;
use Illuminate\Http\Request;

class DynamicPageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function view()
    {
        $dynamic_pages = DynamicPage::latest()->paginate(50);
        
        // if(count($dynamic_pages) > 0)
        // {
        //     foreach($dynamic_pages as $key => $value)
        //     {
                
        //     }
        // }
        
        return view('admin.pages.view', compact('dynamic_pages'));
    }

    public function create()
    {
        $PageCategory = PageCategory::where('page_type', 1)->where('status', 'Active')->get();
        $category = PageCategory::where('page_type', 3)->where('status', 'Active')->get();
        return view('admin.pages.add', compact('PageCategory', 'category'));
    }

    public function edit($id)
    {
        $dynamic_pages = DynamicPage::where('id', $id)->first();
        $PageCategory = PageCategory::where('page_type', 1)->where('status', 'Active')->get();
        $category = PageCategory::where('page_type', 3)->where('status', 'Active')->get();
        return view('admin.pages.edit', compact('dynamic_pages', 'PageCategory', 'category'));
    }

    public function delete($id)
    {
        $pages                  = DynamicPage::find($id);
        if ($pages->delete()) {
            $this->updateSitemap();
            return redirect()->back()->with('error', 'Page Deleted Successfully');
        }
        else
        {
            return redirect()->back()->with('error', 'Something Wrong');
        }
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $banner_image1 = "";
        $image1 = $request->product_image;
        if ($image1) {
            $banner_image1 = time().'banner.'.$image1->extension();  
            $image1->move(public_path('banner_image'), $banner_image1);
        }

        $pages                      = new DynamicPage();
        $pages->location_id         = $request->select_location;
        $pages->category_id         = $request->category_id;
        $pages->name                = $request->name;
        $pages->url_slug            = $request->url_slug;
        $pages->banner_link         = $request->banner_link;
        $pages->banner_description  = $request->banner_description;
        $pages->page_description    = $request->page_description;
        $pages->m_title             = $request->meta_title;
        $pages->description         = $request->meta_description;
        $pages->keyword             = $request->meta_keyword;
        $pages->thum_image          = $banner_image1;
        $pages->status              = $request->status;
        
        if ($pages->save()) {
            
            $page_id = DynamicPage::find($pages->id);
            $page_id->page_id = "#WEBBI".$pages->id;
            $page_id->save();
            
            // if (isset($request->addmore) && $request->addmore) {
            //     foreach ($request->addmore as $key => $value) {
            //         // dd($value);
            //         if (isset($value['t_image']) && $value['t_image']) {
            //             $imageName1 = time().$key.'.'.$value['t_image']->extension();  
                
            //             $value['t_image']->move(public_path('t_image'), $imageName1);
            //         } else {
            //             $imageName1 = $value['old_image'] ?? '';
            //         }

            //         $save_new_table                 = new PageDetails();
            //         $save_new_table->page_id        = $pages->id;
            //         $save_new_table->t_image        = $imageName1;
            //         $save_new_table->background     = $value['background'] ?? '';
            //         $save_new_table->button_link    = $value['button_link'] ?? '';
            //         $save_new_table->before_content = $value['before_content'] ?? '';
            //         $save_new_table->image_side     = $value['image_side'] ?? '';
            //         $save_new_table->description    = $value['description'] ?? '';
            //         $save_new_table->save();
            //     }
            // }
            
            // if (isset($request->we_do) && $request->we_do) 
            // {
            //     foreach ($request->we_do as $key => $value1) 
            //     {
            //         $save_we_do                = new WhatWe();
            //         $save_we_do->page_id       = $pages->id;
            //         $save_we_do->title         = $value1['title'];
            //         $save_we_do->description   = $value1['description'];
            //         $save_we_do->link          = $value1['link'];
            //         $save_we_do->save();
            //     }
            // }

            if (isset($request->faq) && $request->faq) 
            {
                foreach ($request->faq as $key => $value2) 
                {
                    $save_faq                = new FAQ();
                    $save_faq->page_id       = $pages->id;
                    $save_faq->title         = $value2['title'];
                    $save_faq->description   = $value2['description'];
                    $save_faq->save();
                }
            }
            $this->updateSitemap();
            return redirect()->route('admin.pages.view')->with('success', 'Pages Added Successfully');
        }
        return redirect()->back();

    }


    public function update(Request $request, $id)
    {

        // dd($request->all(),$id);

        $image1 = $request->product_image;
        if ($image1) {
            $banner_image1 = time().'banner.'.$image1->extension();  
            $image1->move(public_path('banner_image'), $banner_image1);
        }
        else
        {
            $banner_image1 = $request->old_banner_image;
        }

        $pages                      = DynamicPage::find($id);
        $pages->location_id         = $request->select_location;
        $pages->category_id         = $request->category_id;
        $pages->name                = $request->name;
        $pages->url_slug            = $request->url_slug;
        $pages->banner_link         = $request->banner_link;
        $pages->banner_description  = $request->banner_description;
        $pages->page_description    = $request->page_description;
        $pages->m_title             = $request->meta_title;
        $pages->description         = $request->meta_description;
        $pages->keyword             = $request->meta_keyword;
        $pages->thum_image          = $banner_image1;
        $pages->status              = $request->status;
        
        if ($pages->save()) {
            
            // PageDetails::Where('page_id',$id)->forceDelete(); 
            FAQ::Where('page_id',$id)->forceDelete(); 
            // WhatWe::Where('page_id',$id)->forceDelete(); 
            
            // if (isset($request->addmore) && $request->addmore) {
            //     foreach ($request->addmore as $key => $value) {
            //         // dd($value);
            //         if (isset($value['t_image']) && $value['t_image']) {
            //             $imageName1 = time().$key.'.'.$value['t_image']->extension();  
                
            //             $value['t_image']->move(public_path('t_image'), $imageName1);
            //         } else {
            //             $imageName1 = $value['old_image'] ?? '';
            //         }

            //         $save_new_table                 = new PageDetails();
            //         $save_new_table->page_id        = $pages->id;
            //         $save_new_table->t_image        = $imageName1;
            //         $save_new_table->background     = $value['background'] ?? '';
            //         $save_new_table->button_link    = $value['button_link'] ?? '';
            //         $save_new_table->before_content = $value['before_content'] ?? '';
            //         $save_new_table->image_side     = $value['image_side'] ?? '';
            //         $save_new_table->description    = $value['description'] ?? '';
            //         $save_new_table->save();
            //     }
            // }

            // if (isset($request->we_do) && $request->we_do) 
            // {
            //     foreach ($request->we_do as $key1 => $value1) 
            //     {
            //         $save_we_do                = new WhatWe();
            //         $save_we_do->page_id       = $pages->id;
            //         $save_we_do->title         = $value1['title'] ?? '';
            //         $save_we_do->description   = $value1['description'] ?? '';
            //         $save_we_do->link          = $value1['link'] ?? '';
            //         $save_we_do->save();
            //     }
            // }

            if (isset($request->faq) && $request->faq) 
            {
                foreach ($request->faq as $key2 => $value2) 
                {
                    $save_faq                = new FAQ();
                    $save_faq->page_id       = $pages->id;
                    $save_faq->title         = $value2['title'] ?? '';
                    $save_faq->description   = $value2['description'] ?? '';
                    $save_faq->save();
                }
            }
               
            $this->updateSitemap();
            return redirect()->route('admin.pages.view')->with('success', 'Pages Added Successfully');
        }
        return redirect()->back();
    }

    protected function updateSitemap()
    {
        $pages = DynamicPage::where('status', 'Active')->get();
        $pages = $pages->unique('url_slug');
        $xml = new \SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><urlset></urlset>');
        $xml->addAttribute('xmlns', 'http://www.sitemaps.org/schemas/sitemap/0.9');

        $url = $xml->addChild('url');
        $url->addChild('loc', url('/'));
        $url->addChild('lastmod', now()->toAtomString());
        $url->addChild('priority', '1.00');

        foreach ($pages as $page) {
            $url = $xml->addChild('url');
            $url->addChild('loc', url($page->url_slug));
            $url->addChild('lastmod', $page->updated_at->toAtomString());
            $url->addChild('priority', '0.80');
        }

        $dom = new \DOMDocument('1.0', 'UTF-8');
        $dom->preserveWhiteSpace = false;
        $dom->formatOutput = true;
        $dom->loadXML($xml->asXML());

        $dom->save(base_path('sitemap.xml'));
    }
    
    public function download()
    {
        (new DynamicPageController)->updateSitemap(); 

        $file = base_path('sitemap.xml');
        if (file_exists($file)) {
            return response()->download($file, 'sitemap.xml', [
                'Content-Type' => 'application/xml',
            ]);
        }

        return redirect()->back()->with('error', 'Sitemap file not found.');
    }
    
    public function PageImportStore(Request $request)
    {
        // dd($request->all());

        $this->validate($request, [
          'bulk_upoad_file'  => 'required|mimes:xls,xlsx'
         ]);
        $path = $request->file('bulk_upoad_file');

        $check_data = Excel::import(new ImportClients(), $path);
        
        if ($check_data) {
            return redirect()->back()->with('success', 'Client Import Successfully');
        }
        else
        {
            return redirect()->back()->with('error', 'Something Wrong');
        }
    }
    
    public function download_page()
    {
        return Excel::download(new BookExport(), 'PageDwonload.xlsx');
    }
    
    public function PageSearch(Request $request)
    {
        
        $text_value_search  = $request->text_value_search ?? '';
        
        $users = DynamicPage::orderBy('created_at', 'desc');
        
        $users = $users->where(function($q) use ($text_value_search) { 
                        $q->where('name', 'LIKE', "%".$text_value_search."%")
                        ->orwhere('page_id', 'LIKE', "%".$text_value_search."%")
                        ->orwhere('url_slug', 'LIKE', "%".$text_value_search."%")
                        ->orWhereHas('category', function($q) use ($text_value_search){
                            $q->where('name', 'LIKE', "%".$text_value_search."%");
                        });
                    });
                    
        $dynamic_pages = $users->get();

        // dd($users);

        $view =  view('admin.pages.search', compact('dynamic_pages', 'text_value_search'))->render();
        
        if ($view) {
            $data['project'] = $view;
            $data['status'] = "success";
        }
        else
        {
            $data['status'] = "error";
        }

        return $data;
        
    }

    // Assuming the Excel sheet has a column called 'image_url' with external image links
    // $imageUrl = $request->url_slug;

    // // Download the image
    // $imageContent = Http::get($imageUrl);
    // // dd($imageContent);



    // if ($imageContent->successful()) {

    //     $extension = pathinfo($imageUrl, PATHINFO_EXTENSION);
    //     $filename = time() . '-' . basename($imageUrl);

    //     // Define the path to store the image in the public folder (e.g., 'banner_image')
    //     $destinationPath = public_path('banner_image/' . $filename);

    //     // Save the image content to the destination path
    //     \File::put($destinationPath, $imageContent->body());

    //     // Optionally, store details in the database
    //     $data['name'] = $filename;
    //     $data['external_link'] = $imageUrl;
    //     $data['stored_path'] = 'banner_image/' . $filename;

    // }
}
