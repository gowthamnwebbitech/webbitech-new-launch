<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DynamicPageController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\PageCategoryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\PortFolioController;
use App\Http\Controllers\PricingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/login', function () {
    return view('auth.login');
});
Route::get('/privacy-policy', function () {
    return view('frontend.privacy-policy');
})->name('privacy-policy');
Route::get('/terms-and-condition', function () {
    return view('frontend.terms-and-condition');
})->name('terms-and-condition');

// Route::get('/site-map-new.xml', function () {
//     return view('frontend.site');
// });

Route::post('/user_login', [App\Http\Controllers\IndexController::class, 'UserLogin'])->name('user.login');
Route::get('/offline', function () {
    return view('vendor.laravelpwa.offline');
});

Route::controller(IndexController::class)->group(function () {

    Route::get('/reload-captcha', 'reloadCaptcha')->name('user.career.reloadCaptcha');

    Route::get('/', 'index')->name('user.home');
    Route::get('/company-profile', 'AboutUs')->name('user.about.us');
    Route::get('/blog', 'Blog')->name('user.blog');
    Route::any('/careers', 'Careers')->name('user.careers');
    Route::post('/store/careers','StoreCareers')->name('store.careers');
    Route::any('/webbitech-contact', 'Contact')->name('user.contact');
    // Route::get('/site-map-new.xml', 'SiteMap')->name('user.site.map');
    // Route::get('/pricing', 'Pricing')->name('user.pricing');
    // Route::get('/pricing', 'Pricing')->name('user.pricing');
    // Route::get('/pricing', 'Pricing')->name('user.pricing');
    // Route::get('/pricing', 'Pricing')->name('user.pricing');
    // Route::get('/pricing', 'Pricing')->name('user.pricing');
    // Route::get('/pricing', 'Pricing')->name('user.pricing');
    // Route::get('/pricing', 'Pricing')->name('user.pricing');
    // Route::get('/pricing', 'Pricing')->name('user.pricing');
    // Route::get('/pricing', 'Pricing')->name('user.pricing');

    // Portfolios
    Route::get('/web-design-portfolios', 'WebDesignPortfolio')->name('user.web.design.portfolios');
    Route::get('/logo-design-portfolios', 'LogoDesignPortfolio')->name('user.logo.design.portfolios');
    Route::get('/brochure-design-portfolios', 'BrochureDesignPortfolio')->name('user.brochure.design.portfolios');
    Route::get('/mobile-apps-folio', 'mobileDesignPortfolio')->name('user.mobile.design.portfolios');
     Route::get('/package-folio', 'packagePortfolio')->name('user.package.design.portfolios');

    //Web Design & Development Services
    Route::get('/corporate-website-design-services-in-coimbatore', 'CorporateWebsiteDesign')->name('user.corporate.website.design.services');
    Route::get('/matrimonial-website-design', 'MatrimonialWebsiteDesign')->name('user.matrimonial.website.design.services');
    Route::get('/Job-Portal-Website-Design-Company-in-Coimbatore', 'JobPortalWebsiteDesign')->name('user.job.website.design.services');
    Route::get('/real-estate-website-design-company-in-coimbatore', 'RealEstateWebsiteDesign')->name('user.real.website.design.services');
    Route::get('/redesigning-website-design-company-in-coimbatore', 'RedesigningWebsiteDesign')->name('user.redesigning.website.design.services');
    Route::get('/ecommerce-website-design-company', 'EcommerceWebsiteDesign')->name('user.ecommerce.website.design.services');
    Route::get('/cms-website-company', 'CmsWebsiteDesign')->name('user.cms.website.design.services');
    Route::get('/responsive-web-design-company', 'ResponsiveWebsiteDesign')->name('user.responsive.website.design.services');
    Route::get('/landing-website-design-company-in-coimbatore', 'LandingWebsiteDesign')->name('user.landing.website.design.services');
    Route::get('/website-maintenance-service-company-in-coimbatore', 'MaintenanceWebsiteDesign')->name('user.maintenance.website.design.services');

    // Design & Branding
    Route::get('/digital-branding-company-in-Coimbatore', 'BrandIdentity')->name('user.identity.design.branding.services');
    Route::get('/logo-design-company-in-coimbatore', 'LogoDesignBrand')->name('user.logo.design.branding.services');
    Route::get('/packaging-design', 'PackagingDesign')->name('user.packaging.design.branding.services');
    Route::get('/powerpoint-presentations-service-company-in-coimbatore', 'PowerpointPresentations')->name('user.powerpoint.design.branding.services');
    Route::get('/graphic-design-company-coimbatore', 'GraphicDesignBrand')->name('user.graphic.design.branding.services');
    Route::get('/infographics-design-service-company-in-coimbatore', 'InfographicsBrand')->name('user.infographics.design.branding.services');
    Route::get('/email-template-design-service-company-in-coimbatore', 'EmailTemplate')->name('user.email.design.branding.services');
    Route::get('/brochure-design-company-in-coimbatore', 'BrochureDesignBrand')->name('user.brochure.design.branding.services');
    Route::get('/social-media-package-design-service-in-coimbatore', 'SocialMediaPackage')->name('user.social.package.design.branding.services');
    Route::get('/newsletter-design-service-in-coimbatore', 'NewsletterBrand')->name('user.newsletter.design.branding.services');
    Route::get('/web-banner-design-company-in-coimbatore', 'WebBannerBrand')->name('user.web.banner.design.branding.services');
    Route::get('/video-presentation', 'VideoPresentation')->name('user.presentation.design.branding.services');

    // Digital Marketing
    Route::get('/local-SEO-service-in-coimbatore', 'LocalSearch')->name('user.local.seo.digital.marketing');
    Route::get('/search-engine-marketing-service-in-coimbatore', 'SearchEngineMarketing')->name('user.search.engine.digital.marketing');
    Route::get('/google-adwords-service-provider', 'GoogleAdwords')->name('user.google.adwords.digital.marketing');
    Route::get('/social-media-optimization-services-company-in-coimbatore', 'MediaOptimization')->name('user.media.optimization.digital.marketing');
    Route::get('/seo-services-company-in-coimbatore', 'SeoServices')->name('user.seo.services.digital.marketing');
    Route::get('/social-media-marketing-company-in-coimbatore', 'SocialMediaMarketing')->name('user.media.marketing.digital.marketing');
    Route::get('/pay-per-click-services-in-coimbatore', 'PayPerClick')->name('user.per.click.digital.marketing');
    Route::get('/online-reputation-services-company-in-coimbatore', 'OnlineReputation')->name('user.online.reputation.digital.marketing');
    Route::get('/affiliate-marketing-service-in-coimbatore', 'AffiliateMarketing')->name('user.affiliate.marketing.digital.marketing');
    Route::get('/conversion-rate-optimization-services-in-coimbatore', 'ConversionRate')->name('user.conversion.rate.digital.marketing');
    Route::get('/marketing-automation-services-in-coimbatore', 'MarketingAutomation')->name('user.marketing.automation.digital.marketing');
    Route::get('/display-advertising-service-in-coimbatore', 'DisplayAdvertising')->name('user.display.advertising.digital.marketing');
    Route::get('/email-marketing-service-in-coimbatore', 'EmailMarket')->name('user.email.marketing.digital.marketing');
    Route::get('/influencer-marketing-service-in-coimbatore', 'InfluencerMarketing')->name('user.influencer.marketing.digital.marketing');

    // Mobile Applications
    Route::get('/android-app-development-company-in-coimbatore', 'AndroidApp')->name('user.android.app.mobile.applications');
    Route::get('/ios-app-development-company-in-coimbatore', 'IOSApp')->name('user.ios.app.mobile.applications');
    Route::get('/flutter-app-developement-services-in-coimbatore', 'FlutterApp')->name('user.flutter.app.mobile.applications');
    Route::get('/react-native-app-developement-services-in-coimbatore', 'ReactNative')->name('user.react.native.mobile.applications');
    Route::get('/hybrid-app-developement-services-in-coimbatore', 'HybridApp')->name('user.hybrid.app.mobile.applications');

    // Content Writing Services
    Route::get('/article-writing-service-in-coimbatore', 'ArticalWriting')->name('user.article.writing.content.writing');
    Route::get('/web-content-writing-company-coimbatore', 'ContentWriting')->name('user.web.content.content.writing');
    Route::get('/email-writing-service-in-coimbatore', 'EmailMarketingServices')->name('user.email.writing.content.writing');
    Route::get('/content-writing-company-coimbatore', 'ContentMarketingServices')->name('user.content.writing.content.writing');
    Route::get('/product-description-service', 'ProductDescriptions')->name('user.product.content.writing');
    Route::get('/guest-blog-writing-sevice-in-coimbatore', 'GuestBlogging')->name('user.guest.blog.content.writing');
    Route::get('/copy-writing-service-in-coimbatore', 'CopyWriting')->name('user.copy.writing.content.writing');
    
    // Blog Page
    Route::get('/digital-marketing', 'BlogDigitalMarketing')->name('blog.digital.marketing');
    Route::get('/ecommerce-website', 'BlogEcommerceWebsite')->name('blog.ecommerce.website');
    Route::get('/web-design-company', 'BlogWebDesignCompany')->name('blog.web.design.company');
    Route::get('/matrimonial-website-design-company-in-coimbatore', 'BlogMatrimonialWebsite')->name('blog.matrimonial.website.design.company.coimbatore');
    Route::get('/web-development', 'BlogWebDevelopment')->name('blog.web.development');
    Route::get('/mobile-apps', 'BlogMobileApps')->name('blog.mobile.apps');
    Route::get('/Website-Development-Companies-in-Coimbatore', 'BlogWebsiteDevelopment')->name('blog.Website.Development.Companies.Coimbatore');
    Route::get('/Best-Website-Design-Companies-in-Coimbatore', 'BlogWebsiteDesign')->name('blog.Best.Website.Design.Companies.Coimbatore');
    Route::get('/Top-Secrets-Google-Search-Rankings-In-2024', 'BlogSecretsGoogle')->name('blog.Top.Secrets.Google.Search.Rankings');
    Route::get('/Top-Website-Design-Trends-for-2024', 'BlogTopWebsiteDesign')->name('blog.Top-Website-Design');
    Route::get('/Professional-Website-Designing-company', 'BlogProfessionalDesigning')->name('blog.Professional.Designing');
    Route::get('/Why-Website-Designing-Matters-for-your-brands-success', 'BlogBrandsSuccess')->name('blog.your.brands.success');
    Route::get('/Website-Designer-for-your-Small-Business', 'BlogSmallBusiness')->name('blog.your.Small.Business');
    Route::get('/Best-timing-to-post-youtube-shorts', 'BlogYoutubeShorts')->name('blog.post.youtube.shorts');
    Route::get('/Rethink-Your-Web-Design-and-Web-Development-Strategy', 'BlogRethinkYourWeb')->name('blog.Rethink.Your.Web');
    Route::get('/Premium-Web-Design-Service', 'BlogPremiumWebDesign')->name('blog.Premium.Web.Design');
    Route::get('/ecommerce-website-development-company-coimbatore', 'BlogEcommerceDevelopment')->name('blog.ecommerce.website.development');
    Route::get('/Ecommerce-Website-Design-Company-in-Coimbatore', 'BlogEcommerceDesign')->name('blog.Ecommerce.Website.Design');
    Route::get('/Best-website-Development-Services', 'BlogBestwebsiteDevelopment')->name('blog.Best.website.Development');
    Route::get('/Mobile-App-Development-Frameworks', 'BlogMobileAppDevelopment')->name('blog.Mobile.App.Development');
    Route::get('/Matrimonial-Web-Development-Company-in-India', 'BlogMatrimonialWeb')->name('blog.Matrimonial.Web');
    Route::get('/Best-Ecommerce-Web-Development-Company', 'BlogBestEcommerceWeb')->name('blog.Best.Ecommerce.Web');
    Route::get('/Web-Development-Company-Coimbatore', 'BlogWebDevelopmentCompany')->name('blog.Web.Development.Company');
    Route::get('/Webbitech-Web-Development-Company-coimbatore', 'BlogWebbitechWebDevelopment')->name('blog.Webbitech.Web.Development');
    Route::get('/ecommerce-website-company-in-coimbatore', 'BlogEcommerceWebsiteCompany')->name('blog.ecommerce.website.company');
    
    
    
    // Blog Dynamic

    Route::get('/blog-details/{slug?}', 'BlogDetails')->name('user.blog.details');

    Route::post('/career-submit', 'CareerSubmit')->name('user.career.submit');
    
});


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::post('fetch-staff', [App\Http\Controllers\TaskController::class, 'fetchStaff'])->name('task.staff.fetch');
Route::post('admin-fetch-staff', [App\Http\Controllers\Admin\TaskController::class, 'fetchStaff'])->name('admin.task.staff.fetch');

// Route::post('user-logout', [App\Http\Controllers\HomeController::class, 'UserLogout'])->name('user.login');


Route::group(['prefix'=>'super-admin'],function (){
    Route::middleware(['super_admin', 'auth'])->group(function() {

        Route::get('/index', [App\Http\Controllers\HomeController::class, 'admin_index'])->name('admin.index');
        Route::get('/profile', [App\Http\Controllers\HomeController::class, 'AdminProfile'])->name('admin.profile');
        Route::post('/profile/upload/{id}', [App\Http\Controllers\HomeController::class, 'AdminProfileUpload'])->name('admin.profile.upload');

        Route::group(['prefix'=>'pages'],function (){
            Route::controller(DynamicPageController::class)->group(function () {

                Route::get('/create', 'create')->name('admin.pages.create');
                Route::get('/view', 'view')->name('admin.pages.view');
                Route::get('/edit/{id}', 'edit')->name('admin.pages.edit');
                Route::get('/delete/{id}', 'delete')->name('admin.pages.delete');
                Route::get('/download', 'download_page')->name('admin.pages.download');

                Route::post('/store', 'store')->name('admin.pages.store');
                Route::post('/update/{id}', 'update')->name('admin.pages.update');

                Route::post('/pages-import-store', 'PageImportStore')->name('admin.pages.bulk.store');
                Route::post('/pages-search', 'PageSearch')->name('admin.pages.search');
                Route::get('/download-sitemap', 'download')->name('admin.download-sitemap');

            });
        });

        Route::group(['prefix'=>'page-category'],function (){
            Route::controller(PageCategoryController::class)->group(function () {
                Route::get('/view', 'view')->name('admin.page.category.view');
                Route::get('/price-view', 'price_view')->name('admin.page.category.price.view');
                Route::get('/category-view', 'category_view')->name('admin.page.category.new.view');
                Route::get('/delete/{id}', 'delete')->name('admin.page.category.delete');

                Route::post('/edit', 'edit')->name('admin.page.category.edit');
                Route::post('/store', 'store')->name('admin.page.category.store');
            });
        });


        Route::group(['prefix'=>'blogs'],function (){
            Route::controller(BlogController::class)->group(function () {

                Route::get('/create', 'create')->name('admin.blog.create');
                Route::get('/view', 'view')->name('admin.blog.view');
                Route::get('/edit/{id}', 'edit')->name('admin.blog.edit');
                Route::get('/delete/{id}', 'delete')->name('admin.blog.delete');
                
                Route::post('/store', 'store')->name('admin.blog.store');
                Route::post('/update/{id}', 'update')->name('admin.blog.update');

            });
        });

        Route::group(['prefix'=>'careers'],function (){
            Route::controller(CareerController::class)->group(function () {
                Route::get('/view', 'view')->name('admin.careers.view');
                Route::get('/delete/{id}', 'delete')->name('admin.careers.delete');
                Route::get('/enquiry/delete/{id}', 'enquiryDelete')->name('admin.careers.enquiry.delete');
                Route::post('/edit', 'edit')->name('admin.careers.edit');
                Route::post('/store', 'store')->name('admin.careers.store');
            });
        });

        Route::group(['prefix'=>'testimonials'],function (){
            Route::controller(TestimonialController::class)->group(function () {
                Route::get('/view', 'view')->name('admin.testimonials.view');
                Route::get('/delete/{id}', 'delete')->name('admin.testimonials.delete');

                Route::post('/edit', 'edit')->name('admin.testimonials.edit');
                Route::post('/store', 'store')->name('admin.testimonials.store');
            });
        });
        
        Route::group(['prefix'=>'landing-page'],function (){
            Route::controller(HomeController::class)->group(function () {
                Route::get('/', 'LandingPage')->name('admin.landing.page.view');
                Route::get('/delete/{id}', 'LandingPageDelete')->name('admin.landing.page.delete');
            });
        });
         Route::post('/admin/landing/delete-multiple', [HomeController::class, 'deleteMultiple'])->name('admin.landing.page.delete.multiple');
Route::post('/admin/landing-page/update-status', [HomeController::class, 'updateStatus'])->name('admin.landing.page.update.status');

        
        Route::group(['prefix'=>'contact-page'],function (){
            Route::controller(HomeController::class)->group(function () {
                Route::get('/', 'contactPage')->name('admin.contact.page.view');
                Route::get('/delete/{id}', 'contactPageDelete')->name('admin.contact.page.delete');
            });
        });

        Route::group(['prefix'=>'portfolio'],function (){
            Route::controller(PortFolioController::class)->group(function () {
                Route::get('/view', 'view')->name('admin.portfolio.view');
                Route::get('/delete/{id}', 'delete')->name('admin.portfolio.delete');

                Route::post('/edit', 'edit')->name('admin.portfolio.edit');
                Route::post('/store', 'store')->name('admin.portfolio.store');
            });
        });

        Route::group(['prefix'=>'pricing'],function (){
            Route::controller(PricingController::class)->group(function () {
                Route::get('/view', 'view')->name('admin.pricing.view');
                Route::get('/delete/{id}', 'delete')->name('admin.pricing.delete');

                Route::post('/edit', 'edit')->name('admin.pricing.edit');
                Route::post('/store', 'store')->name('admin.pricing.store');
            });
        });

        Route::group(['prefix'=>'notification'],function (){
            Route::controller(NotificationController::class)->group(function () {
                Route::get('', 'ViewAdminNotification')->name('admin.notification.view');
                Route::post('/status', 'NotificationAdminUpdate')->name('admin.notification.update');
            });
        });

    });
});

Route::controller(IndexController::class)->group(function () {
    Route::any('/category/{slug1?}', 'DemoLanding')->name('user.demo.page');
    
    Route::any('/{slug?}', 'Location')->name('user.location.details');
    Route::post('/store/landing', 'storeLanding')->name('user.details.store');
});