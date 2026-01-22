<?php
ob_start();
ob_clean();

$msg = "";
// Validate and sanitize user input
$aname = isset($_POST['aname']) ? htmlspecialchars(trim($_POST['aname'])) : '';
$email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
$roles = isset($_POST['roles']) ? htmlspecialchars(trim($_POST['roles'])) : '';
$phone = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone'])) : '';
$city = isset($_POST['city']) ? htmlspecialchars(trim($_POST['city'])) : '';

$Date = date('Y-m-d H:i:s');
// dd($roles);
if (isset($_POST['Careers'])) {
    
        $errors = '';
        $filename4 = $_FILES['file1']['name'];
        $filesize4 = $_FILES['file1']['size'];
        $ext2 = strtolower(pathinfo($filename4, PATHINFO_EXTENSION));  // Improved method to get extension
        $image_size4 = ($filesize4 / 1024);  // File size in KB

        if (!empty($filename4)) {
            // Allow only PDF files
            $toemail = "info@webbitech.com";
            $subject = " Application from " . $aname;
            $from = stripslashes($aname) . " <$email>";
            $mime_boundary = "==Multipart_Boundary_x" . md5(mt_rand()) . "x";

            $headers1 = "From: $from\r\n" .
                        "MIME-Version: 1.0\r\n" .
                        "Content-Type: multipart/mixed;\r\n" .
                        " boundary=\"{$mime_boundary}\"";

            $message = "This is a multi-part message in MIME format.\n\n" .
                       "--{$mime_boundary}\n" .
                       "Content-Type: text/html; charset=\"iso-8859-1\"\n" .
                       "Content-Transfer-Encoding: 7bit\n\n" .
                       "<b>Role</b>: $roles<br>" .
                       "<b>Phone</b>: $phone<br>" .
                       "<b>Email</b>: $email<br>" .
                       "<b>City</b>: $city<br>" .
                       
                       "\n\n\n";

            // Attach file
            $tmp_name = $_FILES['file1']['tmp_name'];
            $type = $_FILES['file1']['type'];
            $name = $_FILES['file1']['name'];

            if (is_uploaded_file($tmp_name)) {
                $file = fopen($tmp_name, 'rb');
                $data = fread($file, filesize($tmp_name));
                fclose($file);

                $data = chunk_split(base64_encode($data));

                $message .= "--{$mime_boundary}\n" .
                            "Content-Type: {$type};\n" .
                            " name=\"{$name}\"\n" .
                            "Content-Disposition: attachment;\n" .
                            " filename=\"{$name}\"\n" .
                            "Content-Transfer-Encoding: base64\n\n" .
                            $data . "\n\n";
            }

            $message .= "--{$mime_boundary}--\n";

            $res2 = mail($toemail, $subject, $message, $headers1, '-fnoreply@webbitech.in');
            // dd($res2);
            if ($res2) {
                $msg = "Thanks for Applying with us, We will get back to you shortly!!!";
                $_SESSION['msg'] = $msg;
                header('location:careers');
                exit;
            } else {
                $msg = "Error Occurred. Try Again!";
                $_SESSION['msg'] = $msg;
                header('location:careers');
                exit;
            }
        }
    }

?>
@extends('layouts.front')
@section('title', 'Careers')
@section('description', 'Webbitech is a leading website design and development company in coimbatore with over a decade of experience in designing faster & high functionality websites.')
@section('keyword', '')
@section('og_content')

@endsection

@section('content')

<section class="common-wrapper pb-7 pt-7">
   <div class="container">
      <div class="common-heading text-center">
         <span>Explore Opportunities with Us</span>
         <h1>Careers</h1>
      </div>
   </div>
</section>
<!--common-banner-end-->
<div class="common-color">
   <!--discover-section-start-->
   <section class="padd-both-50 section-theme-4">
      <div class="container">
         <div class="jobs-frame">

            @if($career_details)
            @foreach($career_details as $key => $value)
            <div class="jobs-card">
               <div class="job-content-left">
                  <h3>{{ $value->name }}</h3>
                  <strong class="location-txt"><i class="icon fa fa-map-marker"></i> {{ $value->experience }}</strong>
                  <ul class="tags-list">
                     <li><span class="tag">{{ $value->job_type }}</span></li>
                     <li><span class="tag">{{ $value->time_type }}</span></li>
                     <!--<li><span class="tag">Part Time</span></li>-->
                  </ul>
               </div>
               <div class="job-content-right">
                  <div class="price-box">
                     <strong class="price">{{ $value->salary }}</strong>
                     <span class="txt">Experience : {{ $value->experience }}</span>
                  </div>
                  <span class="btn btn-purple"  onclick="CareerForm('{{ $value->id }}', '{{ $value->role }}')">
                    Apply Now
                </span>
                  <!--<button class="btn btn-purple" data-toggle="modal"    data-target="#modalContactForm">Apply Now</button>-->
               </div>
            </div>
            @endforeach
            @endif

         </div>
      </div>
   </section>
   <!--talk-end-->
</div>

<script src="<?php echo url('');?>/public/admin_assets/js/vendors.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
@section('script')
<div class="modal fade" id="modalContactForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
  aria-hidden="true" style="z-index:999999;">
  <div class="modal-dialog" role="document">
    <div class="modal-content" style="top:100px;">
      <div class="modal-header text-center pad-10">
        <h4 class="modal-title w-100 font-weight-bold fnt-16 fnt-fam">Enter the Details <span id="role"></span></h4>
        <button type="button" class="close btn-roundss" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body pad-0" style="background:#b0c6fff2;">
    
        <div class="text-center">
        <?php if (!empty($_SESSION['msg'])): ?>
            <div class="alert alert-success mt-3" role="alert">
                <?= $_SESSION['msg']; ?>
            </div>
            <?php unset($_SESSION['msg']); ?>
        <?php endif; ?>
        </div>
      
        <form action="{{route('store.careers')}}" class="form-style1 form-style1-new form-wrap1" method="post"
            enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="career_id" id="career_id" value="">
            <div class="form-group">
                <input class="frm-cntrl form-control" type="text" name="name"
                    placeholder="Enter Full Name" required>
            </div>
            <div class="form-group">
                <input class="frm-cntrl form-control" type="text" name="phone"
                    placeholder="Enter Mobile Number" pattern="[5-9]{1}[0-9]{9}" minlength="10" maxlength="10"
                    required>
            </div>
            <div class="form-group">
                <input class="frm-cntrl form-control" type="email" name="email" placeholder="Enter Email ID"
                    required>
            </div>
            <div class="form-group">
                <input class="frm-cntrl form-control" type="text" name="city" placeholder=" City / Area"
                    required>
            </div>
            <label class="clr-000 fnt-fam" for="files">Upload Only PDF *</label>
            <div class="form-group">
                <input class="form-control" type="file" name="file1" id="file1" accept=".pdf">
            </div>
            <div class="form-btn btn-box text-center marg-tp-30">
                <button type="submit" class="theme-btn">Submit<i
                        class="fa fa-angle-right"></i></button>
            </div>
        </form>

      </div>
    </div>
  </div>
</div>
@endsection

<script>
    
        function CareerForm(id, ref) {
            $("#roles").val(ref);
            $('#career_id').val(id);
            $('#modalContactForm').modal('show');
        }
        
    </script>
@endsection