@extends('layouts.front')
@section('title', $location_details->meta_title ?? $location_details->name)
@section('description', $location_details->meta_description)
@section('keyword', $location_details->meta_keyword)
@section('og_content')

@endsection

@section('content')
	
	<style>
	    .blog-content
	    {
	        padding: 2px 16px;
	    }
	    .blog-box
	    {
	        display: flex;
            justify-content: center;
            align-items: center;
            height:100px;
            border-radius: 10px;
	    }
	    .blog-wrapper a
	    {
	        color: #fff;
	    }
	    .blog-content h2
	    {
	        text-align: center;
	    }
	</style>
<?php
    $arr_style = ['#68928c'];
    
?>
	<section class="common-wrapper pb-7 pt-7">
	   <div class="container">
	      <div class="common-heading text-center">
	         <span>{{ $location_details->name }}</span>
	      </div>
	   </div>
	</section>
	<!--common-banner-start-->
	<div class="common-color">
	   <!--blog-section-start-->
	   <section class="blog-wrapper common-padding">
	      <div class="container-fluid">
	         <!--<div class="blog-heading text-center">-->
	         <!--   <span>OUR JOURNAL</span>-->
	         <!--   <h1>Take a look at our latest articles & resources</h1>-->
	         <!--</div>-->
	         <div class="row">
	            <div class="col-lg-12 col-md-12">
	               <div class="row">

	                  @if($dynamic_pages1)
	                  @foreach($dynamic_pages1 as $key => $value)
	                  <?php
                        $curr_key = array_rand($arr_style);
                      ?>
	                  <div class="col-lg-3 col-md-12 mb-4">
	                    <a href="{{ route('user.location.details', $value->url_slug) }}">
	                        <div class="blog-box" style="background: {{ isset($arr_style[$curr_key]) ? $arr_style[$curr_key] : '' }}">
	                           <div class="blog-content">
	                              <h2>
	                                  <a href="{{ route('user.location.details', $value->url_slug) }}"> {{ $value->name }} </a></h2>
	                           </div>
	                        </div>
	                    </a>
	                  </div>
	                  @endforeach
	                  @endif

	               </div>
	            </div>
	            
	         </div>
	      </div>
	</div>
	</section>

@endsection