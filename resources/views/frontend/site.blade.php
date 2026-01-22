
<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    
    @foreach($pricing as $key => $price)
        <url>
          <loc>{{ route('user.location.details', $price->slug) }}</loc>
          <lastmod>{{ $price->created_at->tz('UTC')->toAtomString() }}</lastmod>
          <priority>0.64</priority>
        </url>
    @endforeach
    
    @foreach($pages as $key => $page_slug)
        <url>
          <loc>{{ route('user.location.details', $page_slug->url_slug) }}</loc>
          <lastmod>{{ $page_slug->created_at->tz('UTC')->toAtomString() }}</lastmod>
          <priority>0.64</priority>
        </url>
    @endforeach
    
    @foreach($category as $key => $page_cat)
        <url>
          <loc>{{ route('user.demo.page', $page_cat->slug) }}</loc>
          <lastmod>{{ $page_cat->created_at->tz('UTC')->toAtomString() }}</lastmod>
          <priority>0.64</priority>
        </url>
    @endforeach

</urlset>