<?php
ob_start();
ob_clean();

$msg = "";
// Validate and sanitize user input
$aname = isset($_POST['aname']) ? htmlspecialchars(trim($_POST['aname'])) : '';
$email = isset($_POST['email']) ? filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL) : '';
$message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';
$phone = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone'])) : '';
$city = isset($_POST['city']) ? htmlspecialchars(trim($_POST['city'])) : '';

$Date = date('Y-m-d H:i:s');
// dd($roles);
if (isset($_POST['Submits'])) {
    
        // $errors = '';
        // $filename4 = $_FILES['file1']['name'];
        // $filesize4 = $_FILES['file1']['size'];
        // $ext2 = strtolower(pathinfo($filename4, PATHINFO_EXTENSION)); 
        // $image_size4 = ($filesize4 / 1024); 

        // if (!empty($filename4)) {
            
        // }
        
        $toemail = "info@webbitech.com";
        $subject = " Application from " . $aname;
        $from = stripslashes($aname) . " <$email>";
        $mime_boundary = "==Multipart_Boundary_x" . md5(mt_rand()) . "x";

        $headers1 = "MIME-Version: 1.0\r\n";
        $headers1 .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers1 .= "From: Webbitech <noreply@webbitech.in>\r\n";
        $headers1 .= "Reply-To: $email\r\n";
        // $headers1 .= "CC: info@webbitech.com, design.webbitech@gmail.com\r\n";
        
        $message = "
        <html>
        <head><title>Website Enquiry</title></head>
        <body>
        <table style='width:600px; font-family:Arial, sans-serif; border:1px solid #ddd; border-collapse:collapse;'>
            <tr>
                <td style='padding:15px; background:#366cb4; color:#fff; font-size:18px; font-weight:bold;'>Webbitech</td>
            </tr>
            <tr>
                <td style='padding:15px; font-size:16px; color:#000;'>Website Enquiry Details From <strong style='color:#366cb4;'>$aname</strong></td>
            </tr>
            <tr><td style='padding:10px; border:1px solid #ddd;'> <strong>Name:</strong> $aname </td></tr>
            <tr><td style='padding:10px; border:1px solid #ddd;'> <strong>Email:</strong> $email </td></tr>
            <tr><td style='padding:10px; border:1px solid #ddd;'> <strong>Phone:</strong> $phone </td></tr>
            <tr><td style='padding:10px; border:1px solid #ddd;'> <strong>City:</strong> $city </td></tr>
            <tr><td style='padding:10px; border:1px solid #ddd;'> <strong>Message:</strong> $message </td></tr>
            <tr><td style='padding:15px; font-size:14px;'>Warm Regards,<br> <strong>Webbitech</strong></td></tr>
        </table>
        </body>
        </html>";
        
        
        $contact          = new App\Models\Contact();
        $contact->name    = $aname;
        $contact->email   = $email;
        $contact->phone   = $phone;
        $contact->city    = $city;
        $contact->message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';
        $contact->save();
        
        
        

        // Attach file
        // $tmp_name = $_FILES['file1']['tmp_name'];
        // $type = $_FILES['file1']['type'];
        // $name = $_FILES['file1']['name'];

        // if (is_uploaded_file($tmp_name)) {
        //     $file = fopen($tmp_name, 'rb');
        //     $data = fread($file, filesize($tmp_name));
        //     fclose($file);

        //     $data = chunk_split(base64_encode($data));

        //     $message .= "--{$mime_boundary}\n" .
        //                 "Content-Type: {$type};\n" .
        //                 " name=\"{$name}\"\n" .
        //                 "Content-Disposition: attachment;\n" .
        //                 " filename=\"{$name}\"\n" .
        //                 "Content-Transfer-Encoding: base64\n\n" .
        //                 $data . "\n\n";
        // }

        // $message .= "--{$mime_boundary}--\n";

        $res2 = mail($toemail, $subject, $message, $headers1, '-fnoreply@webbitech.in');
        // dd($res2);
        if ($res2) {
            $msg = "Thanks for Applying with us, We will get back to you shortly!!!";
            $_SESSION['msg'] = $msg;
            header('location:webbitech-contact');
            exit;
        } else {
            $msg = "Error Occurred. Try Again!";
            $_SESSION['msg'] = $msg;
            header('location:webbitech-contact');
            exit;
        }
    }

?>
@extends('layouts.front')
@section('title', 'Contact Us')
@section('description', 'Contact Webbitech for expert website design, development, digital marketing, social media marketing, and mobile app development services to grow your business')
@section('keyword', '')
@section('og_content')

@endsection

@section('content')

<section class="common-wrapper pb-7 pt-7">
        <div class="container">
            <div class="common-heading text-center">
                <span>WEBBITECH</span>
                <h1>Contact Us</h1>
            </div>
        </div>
    </section>
 
    <!--contact-banner-end-->
    <div class="">
        <!--form-start-->
        <section class="form-wrapper py-1">
            <div class="container">
                <div class="row">
                    
                    <div class="col-lg-6 col-md-12 mt-4 details">
                        <div class="contact-details">
                            <span>NEED ANY HELP</span>
                            <h1>Get in touch with us</h1>
                           
                        </div>
                        <div class="address">
                            <div class="common-address">
                                <div>
                                    <img src="<?php echo url('');?>/public/asstes/images/Contact/call.webp" alt="Webbitech Mastero Private Limited - Web Design And Development Company In Coimbatore">
                                </div>
                                <div class="address-content">
                                    <h2>Call</h2>
                                    <p><a class="clr-000 fnt-16" href="tel:+91 9789239293"> For Sales : +91 97892 39293 </a></p>
                                    <p><a class="clr-000 fnt-16" href="tel:+91 8124249066"> For Job : +91 81242 49066 </a></p>
                                   
                                </div>

                            </div>
                        </div>
                        
                        <div class="address">
                            <div class="common-address">
                                <div>
                                    <img src="<?php echo url('');?>/public/asstes/images/Contact/corporate.webp" alt="Webbitech Mastero Private Limited - Web Design And Development Company In Coimbatore">
                                </div>
                                <div class="address-content">
                                    <h2>Corporate office address</h2>
                                    <p>13/1b, Brooke Bond Layout, Krishnasamy Mudaliar Road, Coimbatore - 641002
                                    </p>
                                </div>

                            </div>
                        </div>
                        <div class="address">
                            <div class="common-address">
                                <div>
                                    <img src="<?php echo url('');?>/public/asstes/images/Contact/branch.webp" alt="Webbitech Mastero Private Limited - Web Design And Development Company In Coimbatore">
                                </div>
                                <div class="address-content">
                                    <h2>Branch office at Bangalore</h2>
                                    <p>#3787, 2nd Floor, 13th Cross , BSK 2nd Stage Bangalore - 5600700</p>
                                </div>

                            </div>
                        </div>
                        <div class="contact-icons">
                            <ul class="footer-socialss">
                          		<li class="fb-clr"><a target="_blank"  href="https://www.facebook.com/people/Software-Company-in-coimbatore/100069604812365/"><i class="fa-brands fa-facebook" aria-hidden="true"></i></a></li>
				              	<li class="twitter-clr"><a target="_blank" href="https://twitter.com/webbitech"><i class="fa-brands fa-x-twitter" aria-hidden="true"></i></a></li>
				              	<li class="insta-clr"><a target="_blank" href="https://www.instagram.com/webbitech.maestro/"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a></li>
				              	<li class="youtube-clr"><a target="_blank" href="https://www.youtube.com/channel/UCg1hITAMJPhPEvvlRfjPyCg"><i class="fa-brands fa-youtube" aria-hidden="true"></i></a></li>
				              	<li class="linkedin-clr"><a target="_blank" href="https://www.linkedin.com/company/webbitech/mycompany/"><i class="fa-brands fa-linkedin" aria-hidden="true"></i></a></li>  
                            
                        	</ul>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-12 mt-4">
                        <div class="text-center">
                        <?php if (!empty($_SESSION['msg'])): ?>
                            <div class="alert alert-success mt-3" role="alert">
                                <?= $_SESSION['msg']; ?>
                            </div>
                            <?php unset($_SESSION['msg']); ?>
                        <?php endif; ?>
                        </div>
                        <div class="form-content">
                            <span>SEND US</span>
                            <h1 class="marg-btm-30">Feel free to write</h1>
                            <form action="" class="form-style1 form-style1-new form-wrap1" method="POST" >
                                @csrf

								 <div class="row">
								     <div class="form-group col-md-6">
								 <input class="frm-cntrl form-control" type="text" name="aname" placeholder="Enter Full Name" required>
								 <!-- <input type="hidden" name="role" id="Roles" required> -->
								</div>
								 <div class="form-group col-md-6">
								  <input class="frm-cntrl form-control" type="text" name="phone" placeholder="Enter Mobile Number" pattern="[5-9]{1}[0-9]{9}"  minlength="10"  maxlength="10" required>
								</div>
								 <div class="form-group col-md-6">
								 <input class="frm-cntrl form-control" type="email" name="email" placeholder="Enter Email ID" required>
								</div>
								  <div class="form-group col-md-6">
								 <input class="frm-cntrl form-control" type="text" name="city" placeholder=" City / Area" required>
								</div>

								  <div class="form-group col-md-12 col-md-12">
                               
                                <textarea class=" frm-cntrl form-control" placeholder=" Message" name="message"  rows="5"></textarea>
                            </div>
							<div class="col-lg-6">
								<div class="form-group">

								<input type="text" class="form-control frm-cntrl validate[required] form-input-amaz" id="letters_code" name="letters_code" placeholder="Captcha Code" data-parsley-minlength="4" />
								</div>
							</div>
							<div class="col-lg-6">
								<div class="captcha">
                                    <span>{!! App\Http\Controllers\IndexController::generateCaptcha(config('captcha.default.type')) !!}</span>
                                    <p class="btn btn-danger reload" id="reload" onclick="ReloadCaptach()" style="color: #fff;">↻</p>
                                </div>
							</div>
							<div class="form-btn btn-box text-center marg-tp-30">
							  <button type="submit" name="Submits"  class="theme-btn">Submit<i class="fa fa-angle-right"></i></button></div>
							</form>
                        </div>

                    </div>
                </div>

            </div>

        </section>

        <!--form-end-->

        <!--map-start-->
        <section class="map-wrapper common-padding">
            <div class="container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15665.673615203721!2d76.9602456!3d11.0072014!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ba8591fc2b091d3%3A0xae8a5f0b335f380a!2sWebbitech!5e0!3m2!1sen!2sin!4v1713933806933!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>

<script src="<?php echo url('');?>/public/admin_assets/js/vendors.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script type="text/javascript">

    function ReloadCaptach() {
        $.ajax({
            type: 'GET',
            url: 'reload-captcha',
            success: function(data) {
                $(".captcha span").html(data.captcha);
            }
        });
    }
    
</script>
@endsection