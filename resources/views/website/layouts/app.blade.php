<?php
    $appVersion = "1.0.0";
    $pagename = strtolower(basename($_SERVER['PHP_SELF']));
  //$pagename = Route::currentRouteName();
  
    $pagerouteName = Route::currentRouteName();


    if ($pagerouteName === "index") {
        $bodyClass = "home-page header-page filter-fixed";

    } elseif ($pagerouteName === "property-list") {
        $bodyClass = "inner-page header-page";
    } 
    else {
        $bodyClass = "inner-page hideSearch";
    }
  
  $captcha_new = generateCaptcha();
  $countryCodeSide = countryCodeSide();
  
?>
<!DOCTYPE html>
<html lang="en">
    <head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, user-scalable=0, viewport-fit=cover">
    <title>Staycationer : Exclusive homes</title>
    <meta name="description" content="">
    <meta name="keywords" content="">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link rel="shortcut icon" type="image/png" href="{{ asset('assets/pms/images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/website/css/app.css') }}?v=<?php echo $appVersion; ?>">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script></script>    
    <style>
        .hideSearch .small-search-outer{display:none !important;}
        .hideSearch .search-link{display:none !important;}
        @media (max-width: 1199px) {
            .active~.pStatic {
                position: static !important;
            }
        }
        
        .bookingManage .input-group select {
          max-width: 100px;
        }
    
       .bookingManage .input-group .form-select {
          border-top-right-radius: 0;
          border-bottom-right-radius: 0;
    	  border-color: #8a8a8c;
        }
    
        .bookingManage .input-group .form-control {
          border-top-left-radius: 0;
          border-bottom-left-radius: 0;
          border-left: 1px solid #ced4da; /* Show border between select and input */
    }
    
   .hide-form .form-section .form-submit {
    background-color: #000;
    color: #fff;
    border-radius: 10px;
    width: 100%;
    }
    </style>
</head>
<body data-scroll-id="top" class="{{ $bodyClass }}">
    <div class="container"><div class="containerwidth"></div></div>
    <div class="wrapper clearfix">
        <main class="main clearfix">
            <div class="header-wrapper">
                @include('website.layouts.header') <!-- header -->
                   @yield('content')  <!--  content -->
                @include('website.layouts.footer') <!-- footer -->
              
            </div>
            <form id="otp-form">
    <div class="container rounded shadow-sm p-4 mt-4" id="verify-number" style="display:none; max-width: 600px;">
        <div class="row justify-content-center bookingManage g-3">
            <div class="col-12 text-center mb-3">
                <h3 class="fw-bold">Verify Your Number</h3>
            </div>

            @php
                $countries = DB::table('countries')->get();
            @endphp

            <!-- Country Code + Mobile -->
            <!--<div class="col-12 d-flex gap-2 mb-3">-->
            <!--    <div class="flex-shrink-0" style="min-width: 35%;">-->
            <!--        <select name="country_code" id="country_code" class="form-select">-->
            <!--            @foreach ($countries as $country)-->
            <!--                <option value="{{ $country->phonecode }}" {{ $country->phonecode == 91 ? 'selected' : '' }}>-->
            <!--                    {{ $country->iso }} (+{{ $country->phonecode }})-->
            <!--                </option>-->
            <!--            @endforeach-->
            <!--        </select>-->
            <!--    </div>-->
            <!--    <div class="flex-grow-1">-->
            <!--        <input type="text" class="form-control" name="mobile" id="mobile" placeholder="Enter Your Number">-->
            <!--    </div>-->
            <!--    <div class="flex-grow-1">-->
            <!--        <input type="text" class="form-control" name="booking_id" id="booking_id" placeholder="Enter Booking Id">-->
            <!--    </div>-->
            <!--</div>-->
            
             <div class="col-12 col-lg-6">
                            <div class="form-group">
                                <label>Mobile<sup>*</sup></label>
                                 <div class="input-group">
                                   <select name="country_code" id="country_code" class="form-select">-->
                        @foreach ($countries as $country)
                            <option value="{{ $country->phonecode }}" {{ $country->phonecode == 91 ? 'selected' : '' }}>
                                {{ $country->iso }} (+{{ $country->phonecode }})
                            </option>
                        @endforeach
                    </select>
                                    <!--<input type="tel" class="form-control" name="phone_number" placeholder="Enter phone number">-->
                                    <input type="text" class="form-control" name="mobile" id="mobile" placeholder="Enter Your Number">
                                </div>
                            </div>
            </div>
            
            <div class="col-12 col-lg-6">
                 <!--<div class="flex-grow-1">-->
                 
                    <label>Booking Id<sup>*</sup></label>
                    <input type="text" class="form-control" name="booking_id" id="booking_id" placeholder="Enter Booking Id">
                <!--</div>-->
            </div>

            <!-- Send OTP Button with Spinner -->
            <div class="text-center mt-3">
                <button type="button" id="send-otp-btn" class="btn btn-primary rounded">
                    
                    <span class="btn-text">Send OTP</span>&nbsp;&nbsp;
                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                </button>
            </div>

            <!-- OTP Section -->
            <div class="otp-box text-center" id="otp-section" style="display:none;">
                <div class="col-12">
                    <input type="text" class="form-control mb-2" name="otp" id="otp" placeholder="Enter OTP">
                </div>
                <!-- Verify OTP Button with Spinner -->
                <button type="button" id="verify-otp-btn" class="btn btn-success rounded">
                    <span class="btn-text">Verify OTP</span>&nbsp;&nbsp;
                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                </button>
            </div>

            <!-- Response Message -->
            <div class="col-12 text-center mt-2" id="otp-response"></div>
        </div>
    </div>
</form>
            
        </main>
    </div>
    
    
    <!--start call/whatsap-->
       <div class="contact-Option">   
        <a href="javascript:void(0);" class="call-desktop d-none d-lg-flex" data-fancybox data-src="#contact-form">
        <img src="{{ asset('assets/pms/images/contact.png') }}" alt="" width=43px>
            <!-- <span class="text-white ">CALL</span> -->
        </a>
       
        <a href="tel:+918080816490" class="call-desktop d-none d-lg-flex" target="_blank">
            <svg width="800px" height="800px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.833 4h4.49L9.77 7.618l-2.325 1.55A1 1 0 0 0 7 10c.003.094 0 .001 0 .001v.021a2.026 2.026 0 0 0 .006.134c.006.082.016.193.035.33.039.27.114.642.26 1.08.294.88.87 2.019 1.992 3.141 1.122 1.122 2.261 1.698 3.14 1.992.439.146.81.22 1.082.26a4.43 4.43 0 0 0 .463.04l.013.001h.008s.112-.006.001 0a1 1 0 0 0 .894-.553l.67-1.34 4.436.74v4.32c-2.111.305-7.813.606-12.293-3.874C3.227 11.813 3.527 6.11 3.833 4zm5.24 6.486l1.807-1.204a2 2 0 0 0 .747-2.407L10.18 3.257A2 2 0 0 0 8.323 2H3.781c-.909 0-1.764.631-1.913 1.617-.34 2.242-.801 8.864 4.425 14.09 5.226 5.226 11.848 4.764 14.09 4.425.986-.15 1.617-1.004 1.617-1.913v-4.372a2 2 0 0 0-1.671-1.973l-4.436-.739a2 2 0 0 0-2.118 1.078l-.346.693a4.71 4.71 0 0 1-.363-.105c-.62-.206-1.481-.63-2.359-1.508-.878-.878-1.302-1.739-1.508-2.36a4.59 4.59 0 0 1-.125-.447z" fill="#fff"/></svg>
            <!-- <span class="text-white ">CALL</span> -->
        </a>
        <a href="https://wa.me/918080816490?text=Send a quote" class="whatsapp-links d-none d-lg-flex" target="_blank">
            <svg xmlns="http://www.w3.org/2000/svg" width="78" height="78" viewBox="0 0 78 78">
                <g id="Group_23" data-name="Group 23" transform="translate(-1809 -798)">
                    <path id="Path_79" data-name="Path 79" d="M39,0A39,39,0,1,1,0,39,39,39,0,0,1,39,0Z" transform="translate(1809 798)" fill="#26a800" />
                    <path id="whatsapp-svgrepo-com" d="M41.515,10.4A21.653,21.653,0,0,0,26.068,4,21.9,21.9,0,0,0,7.089,36.8L4,48.135,15.586,45.1A21.854,21.854,0,0,0,41.515,10.4ZM26.068,44.08A18.149,18.149,0,0,1,16.8,41.543l-.662-.414L9.269,42.949l1.821-6.7-.441-.69a18.224,18.224,0,1,1,33.791-9.682A18.371,18.371,0,0,1,26.068,44.08Zm9.958-13.627c-.552-.276-3.227-1.6-3.724-1.765s-.883-.276-1.241.276a24.837,24.837,0,0,1-1.738,2.124c-.3.386-.634.414-1.186,0a14.7,14.7,0,0,1-7.42-6.482c-.579-.965.552-.91,1.6-2.979a1.048,1.048,0,0,0,0-.965c0-.276-1.241-2.979-1.683-4.055s-.883-.91-1.241-.938H18.316a1.958,1.958,0,0,0-1.462.69,6.041,6.041,0,0,0-1.821,4.662,10.537,10.537,0,0,0,2.234,5.655,24.522,24.522,0,0,0,9.351,8.275,10.622,10.622,0,0,0,6.565,1.379,5.517,5.517,0,0,0,3.669-2.593,4.468,4.468,0,0,0,.331-2.593A3.852,3.852,0,0,0,36.026,30.454Z" transform="translate(1823 809)" fill="#fff" />
                </g>
            </svg>
        </a>
</div>

<div class="fixed-mob-contact d-lg-none">
    <div class="row g-0">
        <div class="col">
            <a href="tel:+918080816490" class="btn btn-primary">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                    <g id="SVGRepo_iconCarrier">
                        <g id="style=linear">
                            <g id="call">
                                <path id="vector" d="M21.97 18.33C21.97 18.69 21.89 19.06 21.72 19.42C21.55 19.78 21.33 20.12 21.04 20.44C20.55 20.98 20.01 21.37 19.4 21.62C18.8 21.87 18.15 22 17.45 22C16.43 22 15.34 21.76 14.19 21.27C13.04 20.78 11.89 20.12 10.75 19.29C9.6 18.45 8.51 17.52 7.47 16.49C6.44 15.45 5.51 14.36 4.68 13.22C3.86 12.08 3.2 10.94 2.72 9.81C2.24 8.67 2 7.58 2 6.54C2 5.86 2.12 5.21 2.36 4.61C2.6 4 2.98 3.44 3.51 2.94C4.15 2.31 4.85 2 5.59 2C5.87 2 6.15 2.06 6.4 2.18C6.66 2.3 6.89 2.48 7.07 2.74L9.39 6.01C9.57 6.26 9.7 6.49 9.79 6.71C9.88 6.92 9.93 7.13 9.93 7.32C9.93 7.56 9.86 7.8 9.72 8.03C9.59 8.26 9.4 8.5 9.16 8.74L8.4 9.53C8.29 9.64 8.24 9.77 8.24 9.93C8.24 10.01 8.25 10.08 8.27 10.16C8.3 10.24 8.33 10.3 8.35 10.36C8.53 10.69 8.84 11.12 9.28 11.64C9.73 12.16 10.21 12.69 10.73 13.22C11.27 13.75 11.79 14.24 12.32 14.69C12.84 15.13 13.27 15.43 13.61 15.61C13.66 15.63 13.72 15.66 13.79 15.69C13.87 15.72 13.95 15.73 14.04 15.73C14.21 15.73 14.34 15.67 14.45 15.56L15.21 14.81C15.46 14.56 15.7 14.37 15.93 14.25C16.16 14.11 16.39 14.04 16.64 14.04C16.83 14.04 17.03 14.08 17.25 14.17C17.47 14.26 17.7 14.39 17.95 14.56L21.26 16.91C21.52 17.09 21.7 17.3 21.81 17.55C21.91 17.8 21.97 18.05 21.97 18.33Z" stroke="#ffffff" stroke-width="1.5" stroke-miterlimit="10"></path>
                            </g>
                        </g>
                    </g>
                </svg>
                <span class="text-white ">CALL</span>
            </a>
        </div>
        <div class="col">
            <a href="https://wa.me/918080816490?text=Send a quote" class="btn btn-light">
                <svg xmlns="http://www.w3.org/2000/svg" width="78" height="78" viewBox="0 0 78 78">
                    <g id="Group_23" data-name="Group 23" transform="translate(-1809 -798)">
                        <path id="Path_79" data-name="Path 79" d="M39,0A39,39,0,1,1,0,39,39,39,0,0,1,39,0Z" transform="translate(1809 798)" fill="#26a800" />
                        <path id="whatsapp-svgrepo-com" d="M41.515,10.4A21.653,21.653,0,0,0,26.068,4,21.9,21.9,0,0,0,7.089,36.8L4,48.135,15.586,45.1A21.854,21.854,0,0,0,41.515,10.4ZM26.068,44.08A18.149,18.149,0,0,1,16.8,41.543l-.662-.414L9.269,42.949l1.821-6.7-.441-.69a18.224,18.224,0,1,1,33.791-9.682A18.371,18.371,0,0,1,26.068,44.08Zm9.958-13.627c-.552-.276-3.227-1.6-3.724-1.765s-.883-.276-1.241.276a24.837,24.837,0,0,1-1.738,2.124c-.3.386-.634.414-1.186,0a14.7,14.7,0,0,1-7.42-6.482c-.579-.965.552-.91,1.6-2.979a1.048,1.048,0,0,0,0-.965c0-.276-1.241-2.979-1.683-4.055s-.883-.91-1.241-.938H18.316a1.958,1.958,0,0,0-1.462.69,6.041,6.041,0,0,0-1.821,4.662,10.537,10.537,0,0,0,2.234,5.655,24.522,24.522,0,0,0,9.351,8.275,10.622,10.622,0,0,0,6.565,1.379,5.517,5.517,0,0,0,3.669-2.593,4.468,4.468,0,0,0,.331-2.593A3.852,3.852,0,0,0,36.026,30.454Z" transform="translate(1823 809)" fill="#fff" />
                    </g>
                </svg>
                <span>WHATSAPP</span>
            </a>
        </div>
        
        <div class="col">
             <a href="javascript:void(0);" class="btn btn-primary" data-fancybox data-src="#contact-form">
        <img src="{{ asset('assets/pms/images/contact.png') }}" alt="" width=22px>
            <!-- <span class="text-white ">CALL</span> -->
             <span class="text-white ">Contact</span>
        </a>
        </div>
    </div>
</div>

    
    <!--end call/whatsap-->
    
    <div class="hide-form" id="contact-form" style="display: none; max-width:800px;">
    <div class="container">
        <div class="row">
             <div class="col-12">
                <form class="form-section px-3 py-3 rounded" id="contactFormSide">
                    <h3 class="text-dark py-3">Contact Us</h3>
                    <div class="row g-4">
                        <div class="col-12 col-md-6">
                            <input type="text" name="first_name" id="first_name"
                                class="form-control @error('first_name') is-invalid @enderror"
                                placeholder="First Name*">
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="col-12 col-md-6">
                            <input type="text" name="last_name" id="last_name"
                                class="form-control @error('last_name') is-invalid @enderror" placeholder="Last Name*">
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="col-12 col-md-6">
                            <input type="text" name="email" id="email"
                                class="form-control @error('email') is-invalid @enderror" placeholder="Email Address*">
                            <span class="invalid-feedback"></span>
                        </div>
                         <div class="col-12 col-md-6">
                        <div class="row form-group d-flex gap-1">
                            <div class="col-auto" style="padding-right:0;">
                             <select name="country_code" id="country_code" class="form-select code" style="width:100px;">
                                    @foreach ($countryCodeSide as $country)
                                        <option value="{{ $country->phonecode }}"
                                                {{ old('country_code', $guest['country_code'] ?? 91) == $country->phonecode ? 'selected' : '' }}>
                                                {{ $country->iso }} (+{{ $country->phonecode }})
                                            </option>
                                        @endforeach
                                 </select>
                                       </div>
                                       <div class="col" style="padding-left:0;">
                                       <input type="text" name="phone_number" class="form-control" placeholder="Phone Number*">
                                      </div>
                                 </div>
                         </div>
                        <div class="col-12">
                            <textarea name="message" id="message" placeholder="Message*"
                                class="form-control @error('message') is-invalid @enderror" rows="4"></textarea>
                            <span class="invalid-feedback"></span>
                        </div>
                        <div class="col-5 col-sm">
                            <input type="text" name="captcha" id="captcha"
                                class="form-control @error('captcha') is-invalid @enderror" placeholder="Captcha*">
                            <span class="invalid-feedback"></span>
                        </div>
                        

                        <div class="col-5 col-sm-auto captcha">
                            <span id="show_captcha" class="text-dark">{{ $captcha_new }}</span>
                            <a href="#" id="refreshCaptcha">
                                <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                                    viewBox="0 0 24 24" fill="#e41f26">
                                    <path d=" M17.65 6.35A8 8 0 1 0 19 12h-2a6 6 0 1 1-1.76-4.24L12
                                10h8V2l-2.35 2.35z" />
                                </svg>
                            </a>
                        </div>

                        <div class="col-2 col-sm-auto">
                        </div>
                        <div class="col-12">
                            <div id="success-message" class="alert alert-success d-none" role="alert">
                               Thank you! Your details have been submitted successfully. Our team will get in touch with you shortly.
                            </div>
                            <button type="submit" class="btn form-submit">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
    
    
    <script src="{{ asset('assets/website/js/app.js') }}?v=<?php echo $appVersion; ?>"></script>
    <script src="{{ asset('assets/website/js/hamburger.js') }}?v=<?php echo $appVersion; ?>"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Fancybox.bind('[data-fancybox]', {});
            
            $('#send-otp-btn').on('click', function(e) {
    e.preventDefault();

    let mobile = $('#mobile').val().trim();
    let country_code = $('#country_code').val();
    let booking_id = $('#booking_id').val();
    let token = $('meta[name="csrf-token"]').attr('content');
    let responseBox = $('#otp-response');

    // Spinner elements
    let sendBtn = $('#send-otp-btn');
    let sendSpinner = sendBtn.find('.spinner-border');
    let sendText = sendBtn.find('.btn-text');

    responseBox.removeClass('text-success text-danger').html('');
    $('#otp-section').hide();
    $('.input-block').show();

    if (mobile === '') {
        responseBox.addClass('text-danger').html("Please enter your mobile number.");
        return;
    }
    if (booking_id === '') {
        responseBox.addClass('text-danger').html("Please enter your Booking Id.");
        return;
    }

    // Show Spinner
    sendSpinner.removeClass('d-none');
    sendText.text('Sending...');

    $.ajax({
        url: "{{ route('send.otp') }}",
        method: "POST",
        data: {
            _token: token,
            mobile: mobile,
            country_code: country_code,
            booking_id: booking_id,
        },
        success: function(response) {
            sendSpinner.addClass('d-none');
            sendText.text('Send OTP');

            if (response.status) {
                responseBox.addClass('text-success').html(response.message);
                $('#otp-section').show();
                $('.input-block').hide();
            } else {
                responseBox.addClass('text-danger').html(response.message);
            }
        },
        error: function(xhr) {
            sendSpinner.addClass('d-none');
            sendText.text('Send OTP');

            let message = "Something went wrong.";
            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                if (errors && errors.mobile) {
                    message = errors.mobile[0];
                }
            } else if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }

            responseBox.addClass('text-danger').html(message);
        }
    });
});

$('#verify-otp-btn').on('click', function(e) {
    e.preventDefault();

    let mobile = $('#mobile').val().trim();
    let otp = $('#otp').val().trim();
    let booking_id = $('#booking_id').val();
    let token = $('meta[name="csrf-token"]').attr('content');
    let responseBox = $('#otp-response');

    // Spinner elements
    let verifyBtn = $('#verify-otp-btn');
    let verifySpinner = verifyBtn.find('.spinner-border');
    let verifyText = verifyBtn.find('.btn-text');

    responseBox.removeClass('text-success text-danger').html('');

    if (otp === '') {
        responseBox.addClass('text-danger').html("Please enter the OTP.");
        return;
    }
    if (mobile === '') {
        responseBox.addClass('text-danger').html("Please enter your mobile number.");
        return;
    }
    if (booking_id === '') {
        responseBox.addClass('text-danger').html("Please enter your Booking Id.");
        return;
    }

    // Show Spinner
    verifySpinner.removeClass('d-none');
    verifyText.text('Verifying...');

    $.ajax({
        url: "{{ route('verify.otp') }}",
        method: "POST",
        data: {
            _token: token,
            mobile: mobile,
            otp: otp,
            booking_id: booking_id,
        },
        success: function(response) {
            verifySpinner.addClass('d-none');
            verifyText.text('Verify OTP');

            if (response.status) {
                responseBox.addClass('text-success').html(response.message);
                setTimeout(() => {
                    window.location.href = response.redirect_url;
                }, 1000);
            } else {
                responseBox.addClass('text-danger').html(response.message);
            }
        },
        error: function(xhr) {
            verifySpinner.addClass('d-none');
            verifyText.text('Verify OTP');

            let message = "Something went wrong.";
            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                if (errors && errors.otp) {
                    message = errors.otp[0];
                }
            } else if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }

            responseBox.addClass('text-danger').html(message);
        }
    });
});

function toggleButtonState() {
        var phoneNumber = $('#mobile').val();
        phoneNumber = phoneNumber.replace(/[^0-9]/g, '').slice(0, 12);
        if(phoneNumber[0] == '0'){
            $('#mobile').addClass('border-danger');
            $('#mobile').siblings('p').addClass('text-danger').html("Phone number can't start with 0.");
            
        }else{
            $('#mobile').siblings('p').addClass('text-danger').html("");
            $('#mobile').removeClass('border-danger').html('');
        }
        $('#mobile').val(phoneNumber);
    }
    $('#mobile').on('input', function() {
        toggleButtonState();
    }); 
            
            
        })
    </script>
    
    <script>
      $(document).ready(function() {
    function refreshCaptcha() {
        return $.ajax({
            url: "{{ route('refresh.captcha') }}",
            type: "GET",
            dataType: "json",
            success: function(data) {
                $("#show_captcha").text(data.captcha);
            },
            error: function() {
                console.log("Captcha refresh error");
            }
        });
    }

    $("#refreshCaptcha").click(function(e) {
        e.preventDefault();
        refreshCaptcha();
    });

    $('#listPropertyForm').on('submit', function(e) {
        e.preventDefault();
        $('#success-message').addClass('d-none');
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        // Disable submit button and show spinner
        const $submitBtn = $('.form-submit');
        $submitBtn.prop('disabled', true);
        $submitBtn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Loading...');

        $.ajax({
            url: '{{ route('contactus.submit') }}',
            method: 'POST',
            data: $(this).serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                // Show success message
                $('#success-message').removeClass('d-none');
                $('#listPropertyForm')[0].reset();

                // Refresh captcha
                refreshCaptcha().done(function() {
                    // Scroll to success message
                    $('html, body').animate({
                        scrollTop: $('#success-message').offset().top - 100
                    }, 500);

                    // Hide success message after 5 seconds
                    setTimeout(function() {
                        $('#success-message').addClass('d-none');
                    }, 5000);
                });

                // Reset button state
                $submitBtn.prop('disabled', false);
                $submitBtn.html('Submit');
            },
            error: function(xhr) {
                // Reset button state
                $submitBtn.prop('disabled', false);
                $submitBtn.html('Submit');

                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    let firstErrorField = null;
                    
                    // Refresh captcha
                    refreshCaptcha().done(function() {
                        $.each(errors, function(key, messages) {
                            const input = $('[name="' + key + '"]');
                            input.addClass('is-invalid');
                            if (!firstErrorField) {
                                firstErrorField = input;
                            }
                        });

                        if (firstErrorField) {
                            $('html, body').animate({
                                scrollTop: firstErrorField.offset().top - 100
                            }, 500);
                        }
                    });
                } else {
                    alert('An unexpected error occurred. Please try again.');
                }
            }
        });
    });
});
   
    </script>
    
    </body>
    </html>