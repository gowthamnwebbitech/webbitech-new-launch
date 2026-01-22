<?php

namespace App\Imports;

use App\Models\DynamicPage;
use App\Models\PageCategory;
use App\Models\PageDetails;
use App\Models\FAQ;
use App\Models\WhatWe;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Maatwebsite\Excel\Concerns\ToCollection;
// use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Illuminate\Contracts\Queue\ShouldQueue;

class ImportClients implements ToCollection
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */

    private $data; 

    public function __construct(array $data = [])
    {
        
    }

    public function collection(collection $rows)
    {
        $filename = "";

        // dd($rows);
        foreach ($rows as $key => $value) {
            // dd($value);
            if($value[1] == "Location" && $value[1] != "")
            {
                
            }
            else
            {
                
                if ($value[1] != "") 
                {
                    // dd($value);
                    $array1 = explode('/', $value[5]);
                    $array2 = explode('/', $value[6]);
                    
                    $PageCategory = PageCategory::where('page_type', 1)->where('name', $value[1])->first();
                    $Category = PageCategory::where('page_type', 3)->where('name', $value[2])->first();
                    
                    if($value[0] != "")
                    {
                        $get_page_details = DynamicPage::where('page_id', $value[0])->first();
                        $pages                = DynamicPage::find($get_page_details->id);
                        $pages->location_id   = $PageCategory->id ?? '';
                        $pages->category_id   = $Category->id ?? '';
                        if($value[3])
                        {
                            $pages->name          = $value[3];
                        }
                        if($value[4])
                        {
                            $pages->url_slug      = $value[4];
                        }
                        if($value[6])
                        {
                            $pages->banner_link         = $value[6];
                        }
                        if($value[5])
                        {
                            $pages->banner_description  = $value[5];
                        }
                        if($value[7])
                        {
                            $pages->page_description    = $value[7];
                        }
                        if($value[8])
                        {
                            $pages->m_title             = $value[8];
                        }
                        if($value[9])
                        {
                            $pages->description         = $value[9];
                        }
                        if($value[10])
                        {
                            $pages->keyword             = $value[10];
                        }
                        if($value[11])
                        {
                            $pages->status              = $value[11];
                        }
    
                        if ($pages->save()) {
    
                            if($value[5] != "" && $value[6] != "")
                            {
                                $array1 = explode('/', $value[5]);
                                $array2 = explode('/', $value[6]);
                                
                                FAQ::Where('page_id',$pages->id)->forceDelete();
                                
                                foreach ($array1 as $key => $value1) {
                                    if ($value1 && isset($array2[$key])) {
                                        $save_faq           = new FAQ();
                                        $save_faq->page_id  = $pages->id;
                                        $save_faq->title    = $value1;
                                        $save_faq->description = $array2[$key];
                                        $save_faq->save();
                                    }
                                }
                            }
    
                        }
                    }
                    else
                    {
                        $pages                = new DynamicPage();
                        $pages->location_id   = $PageCategory->id ?? '';
                        $pages->category_id   = $Category->id ?? '';
                        $pages->name          = $value[3];
                        $pages->url_slug      = $value[4];
                        $pages->banner_link         = $value[8];
                        $pages->banner_description  = $value[7];
                        $pages->page_description    = $value[9];
                        $pages->m_title             = $value[10];
                        $pages->description         = $value[11];
                        $pages->keyword             = $value[12];
                        $pages->status              = $value[13];
    
                        if ($pages->save()) {
                            
                            $page_id = DynamicPage::find($pages->id);
                            $page_id->page_id = "#WEBBI".$pages->id;
                            $page_id->save();
        
                            $array1 = explode('/', $value[5]);
                            $array2 = explode('/', $value[6]);
                        
                            foreach ($array1 as $key => $value1) {
                                if ($value1 && isset($array2[$key])) {
                                    $save_faq           = new FAQ();
                                    $save_faq->page_id  = $pages->id;
                                    $save_faq->title    = $value1;
                                    $save_faq->description = $array2[$key];
                                    $save_faq->save();
                                }
                            }
    
    
                        }
                    }

                }
                
            }
        }
        
    }
}
