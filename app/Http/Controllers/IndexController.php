<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Blog;
use App\Models\Career;
use App\Models\CareerEnquiry;
use App\Models\Contact;
use App\Models\DynamicPage;
use App\Models\PageCategory;
use App\Models\PageDetails;
use App\Models\PortFolio;
use App\Models\FAQ;
use App\Models\WhatWe;
use App\Models\Notification;
use Illuminate\Http\Request;
use Auth;
use Mail;

class IndexController extends Controller
{

    public function index()
    {

        \Artisan::call('cache:clear');
        \Artisan::call('config:clear');
        \Artisan::call('route:clear');
        \Artisan::call('view:clear');
        // \Artisan::call('schedule:run');
        
        return view('frontend.index');
    }

    public function AboutUs()
    {
        return view('frontend.about-us');
    }

    public function Blog()
    {
        $blog_details = Blog::where('status', 'Active')->latest()->get();
        $recent_blog = Blog::where('status', 'Active')->limit(5)->latest()->get();
        return view('frontend.blog', compact('blog_details', 'recent_blog'));
    }

    public function BlogDetails($slug)
    {
        $blog_details = Blog::where('url_slug', $slug)->first();
        $recent_blog = Blog::where('status', 'Active')->limit(5)->latest()->get();
        return view('frontend.blog_details', compact('blog_details', 'recent_blog'));
    }

    public function Careers()
    {
        $career_details = Career::where('status', 'Active')->latest()->get();
        return view('frontend.careers', compact('career_details'));
    }
    
    public function StoreCareers(Request $request){
        $filePath = null;
        if ($request->hasFile('file1')) {
            $fileName = time() . '.' . $request->file('file1')->getClientOriginalExtension();
            $filePath = 'uploads/careers_enquiry/' . $fileName;

            $request->file('file1')->move(public_path('uploads/careers_enquiry'), $fileName);
        }

        $career = new CareerEnquiry();
        $career->career_id = $request['career_id'];
        $career->name      = $request['name'];
        $career->phone     = $request['phone'];
        $career->email     = $request['email'];
        $career->city      = $request['city'];
        $career->file      = $filePath;
        $career->save();

        return back()->with('success', 'Application submitted successfully!');
    }

    public function Contact()
    {
        return view('frontend.contact');
    }

    // Portfolios
    public function WebDesignPortfolio()
    {
        $logo_design = Portfolio::where('category_id', 'Web Design')
                    ->orderByRaw('CAST(order_by AS UNSIGNED) ASC')
                    ->get();

        return view('frontend.portfolio.WebDesignPortfolio', compact('logo_design'));
    }

    public function LogoDesignPortfolio()
    {
        // $logo_design = PortFolio::where('category_id', 'Logo Design')->get();
        $logo_design = PortFolio::where('category_id', 'Logo Design')
                        ->orderByRaw('CAST(order_by AS UNSIGNED) DESC')
                        ->get();
        // dd($logo_design[0]);
        return view('frontend.portfolio.LogoDesignPortfolio', compact('logo_design'));
    }

    public function BrochureDesignPortfolio()
    {
        $logo_design = PortFolio::where('category_id', 'Brochure Design')
                        ->orderByRaw('CAST(order_by AS UNSIGNED) DESC')
                        ->get();
        return view('frontend.portfolio.BrochureDesignPortfolio', compact('logo_design'));
    }

    public function mobileDesignPortfolio()
    {
        $logo_design = PortFolio::where('category_id', 'Mobile App Design')
                        ->orderByRaw('CAST(order_by AS UNSIGNED) DESC')
                        ->get();
        return view('frontend.portfolio.mobileDesignPortfolio', compact('logo_design'));
    }
    public function packagePortfolio()
    {
        $logo_design = PortFolio::where('category_id', 'Package Design')
                        ->orderByRaw('CAST(order_by AS UNSIGNED) DESC')
                        ->get();
        return view('frontend.portfolio.packagePortfolio', compact('logo_design'));
    }
    //Web Design & Development Services
    public function CorporateWebsiteDesign()
    {
        return view('frontend.Service.CorporateWebsiteDesign');
    }

    public function MatrimonialWebsiteDesign()
    {
        return view('frontend.Service.MatrimonialWebsiteDesign');
    }

    public function JobPortalWebsiteDesign()
    {
        return view('frontend.Service.JobPortalWebsiteDesign');
    }

    public function RealEstateWebsiteDesign()
    {
        return view('frontend.Service.RealEstateWebsiteDesign');
    }

    public function RedesigningWebsiteDesign()
    {
        return view('frontend.Service.RedesigningWebsiteDesign');
    }

    public function EcommerceWebsiteDesign()
    {
        return view('frontend.Service.EcommerceWebsiteDesign');
    }

    public function CmsWebsiteDesign()
    {
        return view('frontend.Service.CmsWebsiteDesign');
    }

    public function ResponsiveWebsiteDesign()
    {
        return view('frontend.Service.ResponsiveWebsiteDesign');
    }

    public function LandingWebsiteDesign()
    {
        return view('frontend.Service.LandingWebsiteDesign');
    }

    public function MaintenanceWebsiteDesign()
    {
        return view('frontend.Service.MaintenanceWebsiteDesign');
    }

    // Design & Branding
    public function BrandIdentity()
    {
        return view('frontend.Service.BrandIdentity');
    }

    public function LogoDesignBrand()
    {
        return view('frontend.Service.LogoDesignBrand');
    }

    public function PackagingDesign()
    {
        return view('frontend.Service.PackagingDesign');
    }

    public function PowerpointPresentations()
    {
        return view('frontend.Service.PowerpointPresentations');
    }

    public function GraphicDesignBrand()
    {
        return view('frontend.Service.GraphicDesignBrand');
    }

    public function InfographicsBrand()
    {
        return view('frontend.Service.InfographicsBrand');
    }

    public function EmailTemplate()
    {
        return view('frontend.Service.EmailTemplate');
    }

    public function BrochureDesignBrand()
    {
        return view('frontend.Service.BrochureDesignBrand');
    }

    public function SocialMediaPackage()
    {
        return view('frontend.Service.SocialMediaPackage');
    }

    public function NewsletterBrand()
    {
        return view('frontend.Service.NewsletterBrand');
    }

    public function WebBannerBrand()
    {
        return view('frontend.Service.WebBannerBrand');
    }

    public function VideoPresentation()
    {
        return view('frontend.Service.VideoPresentation');
    }

    // Digital Marketing
    public function LocalSearch()
    {
        return view('frontend.Service.LocalSearch');
    }

    public function SearchEngineMarketing()
    {
        return view('frontend.Service.SearchEngineMarketing');
    }

    public function GoogleAdwords()
    {
        return view('frontend.Service.GoogleAdwords');
    }

    public function MediaOptimization()
    {
        return view('frontend.Service.MediaOptimization');
    }

    public function SeoServices()
    {
        return view('frontend.Service.SeoServices');
    }

    public function SocialMediaMarketing()
    {
        return view('frontend.Service.SocialMediaMarketing');
    }

    public function PayPerClick()
    {
        return view('frontend.Service.PayPerClick');
    }

    public function OnlineReputation()
    {
        return view('frontend.Service.OnlineReputation');
    }

    public function AffiliateMarketing()
    {
        return view('frontend.Service.AffiliateMarketing');
    }

    public function ConversionRate()
    {
        return view('frontend.Service.ConversionRate');
    }

    public function MarketingAutomation()
    {
        return view('frontend.Service.MarketingAutomation');
    }

    public function DisplayAdvertising()
    {
        return view('frontend.Service.DisplayAdvertising');
    }

    public function EmailMarket()
    {
        return view('frontend.Service.EmailMarket');
    }

    public function InfluencerMarketing()
    {
        return view('frontend.Service.InfluencerMarketing');
    }

    // Mobile Applications
    public function AndroidApp()
    {
        return view('frontend.Service.AndroidApp');
    }

    public function IOSApp()
    {
        return view('frontend.Service.IOSApp');
    }

    public function FlutterApp()
    {
        return view('frontend.Service.FlutterApp');
    }

    public function ReactNative()
    {
        return view('frontend.Service.ReactNative');
    }

    public function HybridApp()
    {
        return view('frontend.Service.HybridApp');
    }

    // Content Writing Services
    public function ArticalWriting()
    {
        return view('frontend.Service.ArticalWriting');
    }

    public function ContentWriting()
    {
        return view('frontend.Service.ContentWriting');
    }

    public function EmailMarketingServices()
    {
        return view('frontend.Service.EmailMarketingServices');
    }

    public function ContentMarketingServices()
    {
        return view('frontend.Service.ContentMarketingServices');
    }

    public function ProductDescriptions()
    {
        return view('frontend.Service.ProductDescriptions');
    }

    public function CopyWriting()
    {
        return view('frontend.Service.CopyWriting');
    }
    
    // Blog Pages
    public function BlogDigitalMarketing()
    {
        return view('frontend.blog.digital-marketing');
    }
    
    public function BlogEcommerceWebsite()
    {
        return view('frontend.blog.ecommerce-website');
    }
    
    public function BlogWebDesignCompany()
    {
        return view('frontend.blog.web-design-company');
    }
    
    public function BlogMatrimonialWebsite()
    {
        return view('frontend.blog.matrimonial-website-design-company-in-coimbatore');
    }
    
    public function BlogWebDevelopment()
    {
        return view('frontend.blog.web-development');
    }
    
    public function BlogMobileApps()
    {
        return view('frontend.blog.mobile-apps');
    }
    
    public function BlogWebsiteDevelopment()
    {
        return view('frontend.blog.website-development-companies-in-coimbatore');
    }
    
    public function BlogWebsiteDesign()
    {
        return view('frontend.blog.Best-Website-Design-Companies-in-Coimbatore');
    }
    
    public function BlogSecretsGoogle()
    {
        return view('frontend.blog.Top-Secrets-Google-Search-Rankings-In-2024');
    }
    
    public function BlogTopWebsiteDesign()
    {
        return view('frontend.blog.Top-Website-Design-Trends-for-2024');
    }
    
    public function BlogProfessionalDesigning()
    {
        return view('frontend.blog.Professional-Website-Designing-company');
    }
    
    public function BlogBrandsSuccess()
    {
        return view('frontend.blog.Why-Website-Designing-Matters-for-your-brands-success');
    }
    
    public function BlogSmallBusiness()
    {
        return view('frontend.blog.Website-Designer-for-your-Small-Business');
    }
    
    public function BlogYoutubeShorts()
    {
        return view('frontend.blog.Best-timing-to-post-youtube-shorts');
    }
    
    public function BlogRethinkYourWeb()
    {
        return view('frontend.blog.Rethink-Your-Web-Design-and-Web-Development-Strategy');
    }
    
    public function BlogPremiumWebDesign()
    {
        return view('frontend.blog.Premium-Web-Design-Service');
    }
    
    public function BlogEcommerceDevelopment()
    {
        return view('frontend.blog.ecommerce-website-development-company-coimbatore');
    }
    
    public function BlogEcommerceDesign()
    {
        return view('frontend.blog.Ecommerce-Website-Design-Company-in-Coimbatore');
    }
    
    public function BlogBestwebsiteDevelopment()
    {
        return view('frontend.blog.Best-website-Development-Services');
    }
    
    public function BlogMobileAppDevelopment()
    {
        return view('frontend.blog.Mobile-App-Development-Frameworks');
    }
    
    public function BlogMatrimonialWeb()
    {
        return view('frontend.blog.Matrimonial-Web-Development-Company-in-India');
    }
    
    public function BlogBestEcommerceWeb()
    {
        return view('frontend.blog.Best-Ecommerce-Web-Development-Company');
    }
    
    public function BlogWebDevelopmentCompany()
    {
        return view('frontend.blog.Web-Development-Company-Coimbatore');
    }
    
    public function BlogWebbitechWebDevelopment()
    {
        return view('frontend.blog.Webbitech-Web-Development-Company-coimbatore');
    }
    
    public function BlogEcommerceWebsiteCompany()
    {
        return view('frontend.blog.ecommerce-website-company-in-coimbatore');
    }
    
    public function CareerSubmit(Request $request)
    {
        
    }

    public function DemoLanding($url_slug)
    {
        $location_details = PageCategory::where('page_type', 3)->where('slug', $url_slug)->first();
        $dynamic_pages1 = DynamicPage::where('category_id', $location_details->id)->get();
        // dd($dynamic_pages1);
        return view('frontend.Location', compact('location_details', 'dynamic_pages1'));
    }

    public function Location(Request $request,$slug)
    {
        $location_details = PageCategory::where('page_type', 2)->where('slug', $slug)->first();
        if($location_details)
        {
            return view('frontend.pricing', compact('location_details'));
        }
        
        $dynamic_pages = DynamicPage::where('url_slug', $slug)->first();
        
        if($dynamic_pages)
        {
            $dynamic_pages1 = DynamicPage::whereNot('url_slug', $slug)->where('category_id', $dynamic_pages->category_id)->limit(10)->get();
            $location_details = PageCategory::where('page_type', 3)->get();
            
            $previousPost = DynamicPage::where('id', '<', $dynamic_pages->id)->latest()->first();
        
            // Get the next post
            $nextPost = DynamicPage::where('id', '>', $dynamic_pages->id)->oldest()->first();
            return view('frontend.DemoLanding', compact('dynamic_pages', 'dynamic_pages1', 'location_details', 'previousPost', 'nextPost'));
        }
        
        return abort(404);
        // return view('auth.login');

    }
    
    public function storeLanding(Request $request){
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'phone'   => 'required|digits_between:8,15',
            'city'    => 'required|string|max:100',
            'message' => 'nullable|string|max:1000',
        ]);
    
        $contact = new Contact();
        $contact->name    = $validated['name'].'['.$request->page_url.']';
        $contact->email   = $validated['email'];
        $contact->phone   = $validated['phone'];
        $contact->city    = $validated['city'];
        $contact->message = htmlspecialchars(trim($validated['message'] ?? ''));
        $contact->save();
        
        $dynamic_pages = DynamicPage::where('url_slug', $request->page_url)->first();
        
        if($dynamic_pages)
        {
            $dynamic_pages1 = DynamicPage::whereNot('url_slug', $request->page_url)->where('category_id', $dynamic_pages->category_id)->limit(10)->get();
            $location_details = PageCategory::where('page_type', 3)->get();
            
            $previousPost = DynamicPage::where('id', '<', $dynamic_pages->id)->latest()->first();
        
            // Get the next post
            $nextPost = DynamicPage::where('id', '>', $dynamic_pages->id)->oldest()->first();
            
            return redirect()->route('user.location.details',$request->page_url);
        }
    }

    public function UserLogin(Request $request)
    {
        $field = 'email';

        // $request->merge([$field => $request->input('login')]);

        if (Auth::attempt($request->only($field, 'password'))) {
            // dd(Auth::user()->user_type);
            if (Auth::check() && Auth::user()->user_type == 'super_admin') {
                return redirect()->route('admin.index')->with('success', 'Login Successfully');
                // return redirect('/admin');
            }
            elseif (Auth::check() && Auth::user()->user_type == 'admin') {
                return redirect()->route('two.admin.index')->with('success', 'Login Successfully');
                // return redirect('/admin');
            }
            elseif (Auth::check() && Auth::user()->user_type == 'sub_admin') {
                return redirect()->route('sub.admin.index')->with('success', 'Login Successfully');
            }
            elseif (Auth::check() && Auth::user()->user_type == 'staff') {
                return redirect()->route('staff.index')->with('success', 'Login Successfully');
            }
        }

        return redirect()->back()->with('error', 'These credentials do not match our records.');
    }
    
    public function reloadCaptcha()
    {
        $configCaptchaType = config('captcha.CAPTCHA_TYPE');

        // Initialize variable to store captcha type
        $captchaType = '';

        // If the config number is 0, set captcha type to 'flat' (alphanumeric)
        // If it's 1, set captcha type to 'math'
        if ($configCaptchaType == 0) {
            $captchaType = 'alphanumeric';
        } else {
            $captchaType = 'math';
        }

        // the generated type will be stored in the captchaImage
        $captchaImage = captcha_img($captchaType);

        // Return JSON response with the generated captcha image
        return response()->json(['captcha' => $captchaImage]);
    }

    public static function generateCaptcha()
    {
        $configCaptchaType = config('captcha.CAPTCHA_TYPE');

        // If the config number is 0, generate a 'flat' (alphanumeric) captcha,
        // otherwise, generate a 'math' captcha
        if ($configCaptchaType == 0) {
            return captcha_img('alphanumeric');
        } else {
            return captcha_img('math');
        }
    }
    
    public function SiteMap()

    {

        $page_location = \App\Models\PageCategory::where('page_type', 1)->get();
        $pricing = \App\Models\PageCategory::where('page_type', 2)->get();
        $category = \App\Models\PageCategory::where('page_type', 3)->get();
        $pages = \App\Models\DynamicPage::latest()->get();

  

        return response()->view('frontend.site', [

            'page_location' => $page_location,
            'pricing' => $pricing,
            'category' => $category,
            'pages' => $pages

        ])->header('Content-Type', 'text/xml');

    }
    
    // public function Pricing()
    // {
    //     return view('frontend.pricing');
    // }
}
