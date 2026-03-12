@extends('website.layouts.app')
@section('content')
<style>
    .bookingterms{
        font-size: 14px;
    }

    @media only screen and (max-width:567px){
        .bookingterms{
        font-size: 12px;
    }
    }
    
   
    
    .section-all-reviews .heading-reviews {
    position: relative;
    }

    
</style>
<div class="breadcrum">
    <div class="container-fluid">
        <ul>
          <li><a href="{{route('index')}}">Home</a></li>
            <li>Booking</li>
        </ul>
    </div>
</div>

<div class="container-fluid mt-5 payment-pageback">
    <div class="row">
        <div class="col-auto">
            <a href="{{ route('property-detail', [
                            'slug' => $property->url_key, 
                            'ptype' => $property->ptype,
                            'check_in'=>request()->input('checkin'),
                            'check_out'=>request()->input('checkout'),
                            'adults'=>request()->input('adults'),
                            'children'=>request()->input('children'),
                            'total_guests'=>request()->input('total_guests'),
                            'tot_no_of_days'=>request()->input('tot_no_of_days'),
                            
                            ]) }}" class="back d-flex gap-2 align-items-center text-decoration-none text-dark">
                <i class="icon-arrow-left"></i>
                <h5 class="mb-0">Go Back</h5>
            </a>
        </div>
    </div>
</div>

<section class="section-payment-page">
	<div class="container-fluid">
		<div class="row g-5">
			<div class="col-12 col-lg">
				<div class="row gy-5">
					<div class="col-12">
                        <div class="row align-items-center g-4">
                            <div class="col-12 col-xl-5">
                                @php $firstImage = $property->imagesWebsite->first(); @endphp
                                @if($firstImage)
                                    <img src="{{ asset($firstImage->medium_image ?? 'assets/images/noimage-property.jpg') }}" alt="" class="img-fluid rounded">
                                @else
                                    <img src="{{ asset('assets/images/noimage-property.jpg') }}" alt="">
                                @endif
                            </div>
                            <div class="col-12 col-xl-7">
                                <h2 class="property-heading">
                                    {{ $property->unit_name_website ?? '' }}
                                </h2>
                                <div class="d-flex justify-content-between mt-3">
                                    <span>
                                        {{ $property->locationData->location_name ?? '' }}, {{ $property->state }}
                                    </span>
                                      @if ($property && $property->homeReviews->isNotEmpty()) 
                                    <div class="ratings d-flex gap-3">
                                        @php
                                            $averageRating = $property->homeReviews->avg('rating') ?? 5;
                                        @endphp
                                        <span class="btn btn-outline-primary rounded-pill" style="cursor: unset;">
                                            {{ number_format($averageRating, 1) }}
                                            <i class="icon-star"></i>
                                        </span>
                                        <a href="javascript:void()" class="reviews" data-fancybox data-src="#all-reviews">
                                            {{ $totalReviews == 1 ? $totalReviews . ' Review' : $totalReviews . ' Reviews' }}
                                        </a>
                                    </div>
                                     @endif
                                </div>
                                    <div class="edit mt-3">
                                        <a href="{{ route('property-detail', [
                            'slug' => $property->url_key, 
                            'ptype' => $property->ptype,
                            'check_in'=>request()->input('checkin'),
                            'check_out'=>request()->input('checkout'),
                            'adults'=>request()->input('adults'),
                            'children'=>request()->input('children'),
                            'total_guests'=>request()->input('total_guests'),
                            'tot_no_of_days'=>request()->input('tot_no_of_days'),
                            
                            ]) }}" class="d-flex justify-content-end">Edit</a>
                                    </div>
                                    <div class="bg-subPrimamry">
                                        <div class="col-12 col-md-4">
                                            <div class="even-col">
                                                   <small>Check-in</small>
                                                    <br>
                                                    <span><b>{{ date('d M Y', strtotime($requestParameters['ci_date'] ?? '')) }}</b></span>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-4">
                                            <div class="even-col">
                                                   <small>Check-out</small>
                                                    <br>
                                                    <span><b>{{ date('d M Y', strtotime($requestParameters['co_date'] ?? '')) }}</b></span>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-4">
                                            <div class="odd-col">
                                                   <small>Guests</small>
                                                    <br>
                                                    <span><b>{{ $requestParameters['adultsCount'] == 1 ? $requestParameters['adultsCount'] . ' Adult' : $requestParameters['adultsCount'] . ' Adults' }} , {{ $requestParameters['childrenCount'] == 1 ? $requestParameters['childrenCount'] . ' Children' : $requestParameters['childrenCount'] . ' Children' }}</b></span>
                                            </div>
                                        </div>
                                    </div>                             
                                </div>
                                </div>
                            </div>

                        <div class="col-12">
                        <form action="#" method="post" id="yourFormId" class="form-group mt-4 user-form px-4 py-4">
                            @csrf
                            <h3>Guest Information</h3>
                            <div class="row g-4"> 
                                <input type="hidden" name="property_id" id="property_id" value="{{ $property->id }}">
                                <input type="hidden" name="ptype" id="ptype" value="{{ $property->ptype }}">
                                <input type="hidden" name="channel" id="channel" value="Website">
                                <div class="col-12 col-md-6">
                                    <input type="text" class="form-control" name="first_name" id="first_name" value="{{ old('first_name') }}" placeholder="First Name*">
                                </div>
                                <div class="col-12 col-md-6">
                                    <input type="text" class="form-control" name="last_name" id="last_name" value="{{ old('last_name') }}"placeholder="Last Name*">
                                </div>

                                <div class="col-12 col-md-6">
                                    <div class="row form-group d-flex gap-2">
                                        @php
                                            $countries = DB::table('countries')->get();
                                        @endphp
                                        <div class="col-auto">
                                            <select name="country_code" id="country_code" class="form-select country_code" class="form-select">
                                                @foreach ($countries as $country)
                                                    <option data-countryCode="{{$country->phonecode}}" value="{{ $country->phonecode }}"
                                                        {{ $country->phonecode == 91 ? 'selected' : '' }}>
                                                        {{ $country->iso }} (+{{ $country->phonecode }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col">
                                            <input type="text" class="form-control" placeholder="Phone Number*" name="phone_number" id="phone_number" maxlength="12" minlength="6">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-md-6">
                                    <input type="text" class="form-control" placeholder="Email Address*" name="email" id="email" value="{{ old('email') }}">
                                </div>

                                <div class="col-12 col-md-6">
                                    <input type="text" class="form-control" placeholder="State*" name="state" id="state" value="{{ old('state') }}">
                                </div>
                                <div class="col-12 col-md-6">
                                    <input type="text" class="form-control" placeholder="City*" name="city" id="city" value="{{ old('city') }}">
                                </div>

                                <div class="col-12">
                                    <input type="text" class="form-control" placeholder="Address*" name="address" id="address" value="{{ old('addresss') }}">
                                </div>
                            </div>
                        </form>
                    </div>

				</div>
			</div>

            <div class="col-12 col-lg-auto">
                <div class="booking-form ms-0 detailSearch">
                    <div class="price-container">
                        <div class="price-row py-2">
                            <div class="col-12 mt-3 mx-3 mb-3">
                                <h3>Price Details</h3>
                            </div>

                            <div class="col-12 bg-white rounded px-0">
                                <div class="price d-flex justify-content-between align-items-center py-3 px-3 form-row">
                                    <h6>Subtotal (<span class="fw-bold">{{ $requestParameters['price_per_night_num_formatted'] ?? '' }} X {{ $requestParameters['tot_no_of_days'] == 1 ? $requestParameters['tot_no_of_days'] . ' night' : $requestParameters['tot_no_of_days'] . ' nights' }}</span>)</h6>
                                    <span class="fw-bold">&#8377;{{ $requestParameters['total_price_multiple'] ?? '' }}</span>
                                </div>

                                @php
                                    // Decode the JSON string into an array
                                    $charges = json_decode($requestParameters['additionalCharges'], true);
                                @endphp
                                
                                @if(!empty($charges))
                                    @foreach($charges as $charge)
                                        @php
                                            $amount = ($charge['type_option'] == 'Per_Stay') ? $charge['price'] : ($charge['final_additional_charge'] ?? 0);
                                        @endphp
                                        <div class="price d-flex justify-content-between align-items-center py-3 px-3 form-row">
                                            <h6>{{ $charge['name'] }}</h6>
                                            <span class="additionalChargesAmount">&#8377;{{ $amount }}</span>
                                        </div>
                                    @endforeach
                                @endif

                                @if($requestParameters['total_extra_guest_charge'] != 0)
                                    <div class="price d-flex justify-content-between align-items-center py-3 px-3 form-row">
                                        <h6>Extra Guest Charge (<span class="extraGuestCharge">{{ $requestParameters['extra_guest_charge'] ?? '' }}</span>
                                            x <span class="totalNight">{{ $requestParameters['tot_no_of_days'] ?? '' }}</span> )</span></h6>
                                        <span class="additionalChargesAmount">&#8377;{{ $requestParameters['total_extra_guest_charge'] ?? '' }}</span>
                                    </div>
                                @endif
                                @if($requestParameters && isset($requestParameters['discountAmount']) && $requestParameters['discountAmount'] != 0.00)
                                    <div class="price d-flex justify-content-between align-items-center py-3 px-3 form-row">
                                        <h6>Offer Code (<span class="">{{ $requestParameters['discountCode'] ?? 'Test' }}</span>)</h6>
                                        <span class=""><span>-&#8377;{{ $requestParameters['discountAmount'] ?? '200' }}</span></span>
                                    </div>
                                @endif
                                <div class="price d-flex justify-content-between align-items-center py-3 px-3 form-row">
                                    <h6>Taxes (<span class="tax">{{ $requestParameters['tax'] ?? '' }}</span>%)</span></h6>
                                    <span class="">&#8377;{{ $requestParameters['formatted_total_taxable_amount'] ?? '' }}</span>
                                </div>
                                <div class="price d-flex justify-content-between align-items-center py-3 px-3 final-price">
                                    <h6>Total incl. taxes</h6>
                                    <span class="">&#8377;{{ $requestParameters['num_formatted_tot_price'] ?? '' }}</span>
                                </div>
                                <div class="price d-flex justify-content-between align-items-center py-3 px-3 final-price">
                                    <h6>Booking Amount Payable - 50%</h6>
                                    <span class="">&#8377;{{ number_format( $requestParameters['total_price']/2) ?? '' }}</span>
                                </div>
                                <div class="price d-flex justify-content-between align-items-center py-3 px-3 final-price">
                                    <h6>Balance upon Checkin</h6>
                                    <span class="">&#8377;{{ number_format( $requestParameters['total_price']/2) ?? '' }}</span>
                                </div>
                            </div>

                            <div class="col-12 mt-3 px-2 py-2">
                                <label for="aggrement">
                                    <div class="aggrement d-flex gap-2 align-items-center">
                                        <input type="radio" id="aggrement">
                                        <span class="bookingterms">I accept and agree to the <a href="javascript:void(0);" data-fancybox data-src="#termsandCondition" class="">Terms and Conditions.</a></span>
                                    </div>
                                </label>

                                <button type="submit" class="btn fw-bold w-100 btn-primary rounded text-white mt-3 payNowcreate" disabled>
                                    Make Payment  &nbsp;&nbsp;<span id="spinner_new_form" class="spinner-border spinner-border-sm " style="color: #fff; display: none;" role="status"  aria-hidden="true" ></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        let mm = gsap.matchMedia();

                        mm.add(
                        "(min-width: 1400px)",
                        function() {
                            ScrollTrigger.create({
                            trigger: ".booking-form",
                            start: () => `top 120px`,
                            pin: true,
                            // markers: true,
                            end: "bottom bottom",
                            endTrigger: ".section-payment-page"
                            });
                        });

                        //  const form = document.querySelector('.booking-form'); // Make sure your form has this class
                        //   const leftColumn = document.querySelector('.section-payment-page'); // Replace with the class or id of the left column

                        //   // Create the ScrollTrigger
                        //   ScrollTrigger.create({
                        //       trigger: form,  // Pin the booking form
                        //       start: "top 30px",  // Pin when the form reaches 80px from the top
                        //       pin: true,  // Pin the element in place
                        //       endTrigger: leftColumn,  // Stop pinning when the left column reaches the bottom
                        //       end: () => `bottom ${leftColumn.offsetHeight + 0}px`,  // Adjust the unpin point with a buffer of 20px
                        //       scrub: true,  // Smooth scrolling effect
                        //       markers: true,  // Enable markers for debugging
                        //   });

                    });
                </script>
            </div>
		</div>
	</div>
</section>

<!-- All reviews  -->
@if ($property && $property->homeReviews->isNotEmpty()) 
<div class="container section-all-reviews" id="all-reviews" style="display:none;">
    <div class="row">
        <div class="col-12 heading-reviews">
            <!-- <div class="heading-reviews"> -->
            <h3>Reviews</h3>
            <!-- </div> -->
        </div>
        <div class="feedback-section mt-3">
            <div class="row g-3">
                @foreach ($property->homeReviews as $reviews)
                <div class="col-12">
                    <div class="row">
                        <div class="review-card py-2 px-2">
                            <div class="row">
                                <div class="col-12 col-xl">
                                    <div class="col-12 col-xl-12 d-flex gap-3">
                                        <div class="profile-img small-round-img">
                                            {{collect(explode(' ', $reviews->guest_name))->map(fn($p) => strtoupper(substr($p, 0, 1)))->join('')}}
                                        </div>
                                        <div class="about-info d-flex flex-column">
                                            <h6 class="text-dark mb-0">{{ strtoupper($reviews->guest_name) ?? ''}}</h6>
                                            <span class="rating">{{ number_format($reviews->rating,1) ?? ''}} <i class="icon-star"></i></span>
                                        </div>
                                    </div>

                                    <div class="col-12 col-xl-12 mt-1">
                                        <div class="feedback-content">
                                            <p>{{$reviews->comment ?? ''}}</p>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-12 col-xl-3">
                                    @if($reviews->file_type == 'video')
                                    <a href="{{ $reviews->media_url ?? ''}}" data-fancybox class="review-video">
                                        <img src="{{ $reviews->thumbnail_url ?? ''}}" alt="" class="img-fluid rounded">
                                    </a>
                                    @else
                                    <a href="{{ $reviews->media_url  ?? ''}}" target="_blank">
                                        <img src="{{ $reviews->media_url  ?? ''}}" alt="" class="img-fluid rounded">
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif
<!-- All reviews  -->
<div id="termsandCondition" class="popup">
   {!! $termsandCondition->terms_and_condition ?? '' !!}
</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
     Fancybox.bind('[data-fancybox]', {}); 

    });        
</script>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function(){
        
        $('#aggrement').on('click', function() {
            let isChecked = false; 
            isChecked = !isChecked;
            $(this).prop('checked', isChecked);
            $('.payNowcreate').prop('disabled', !isChecked);
        });

        Fancybox.bind("[data-custom-fancy]", {
            hideScrollbar: true,
            closeButton: false,
        })
        
        $('.payNowcreate').on('click', function(e) {
        e.preventDefault();  
        var button = $(this);
        var spinner = button.find('.spinner-border');
        spinner.show(); // Show the spinner
        button.prop('disabled', true);
        
        let formdata = $('#yourFormId').serialize();
        const requestParameters = @json($requestParameters);
        
        $.each(requestParameters, function (key, value) {
            formdata += '&' + encodeURIComponent(key) + '=' + encodeURIComponent(value);
        });

        $.ajax({
            url: "{{ route('property-booking-payment') }}",  
            type: "POST",  
            data: formdata,  
            requestParameters: requestParameters,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')  
            },
            success: function(response) {
                if (response['status'] == true) {
                    
                    spinner.hide(); 
                    button.prop('disabled', false); 
                    
                    if(response.orderId){
                    let order_id =  response.orderId;
                    let razorpay_id =  response.razorpayId;
                    let amount =  response.amount;
                        var options = {
                            "key": razorpay_id,
                            "amount": amount, 
                            "currency": "INR",
                            "name": "Vendor Payment",
                            "description": "enter text here",
                            "order_id": order_id, 
                            "handler": function (response){
                                console.log(response.razorpay_order_id,"payment done");
                                /* Payment Status */
                                $.ajax({
                                    type:'GET',
                                    url:"{{ route('property-booking-update') }}",
                                    data:{
                                        razorpay_order_id:response.razorpay_order_id,
                                        razorpay_payment_id:response.razorpay_payment_id
                                    },
                                    success:function(data){
                                       
                                        window.location.replace("{{ route('payment.thankYou') }}?orderId=" + data.orderId);
                                    }
                                });
                            },
                            "prefill": {
                                "name": "",
                                "email": ""
                            },
                            "theme": {
                                "color": "#3399cc"
                            },
                            "modal": {
                                "ondismiss": function () {
                                    window,location.replace("{{ route('payment-failure') }}");

                                }
                            }
                        };
                        var rzp = new Razorpay(options);
                        rzp.open();
                        rzp.on('payment.failed', function (response){
                            window,location.replace("{{ route('payment-failure') }}");
                        });
                    }
                }
                else {
                    if (response.status === false && response.redirect) {
                    window.location.href = response.redirect;
                    }
                    var errors = response['errors']; 
                    if (errors) {
                        $.each(errors, function(key, value) {
                            console.log(value[0], "value[0]"); 
                            var elementId = key.replace(/\./g, '_'); 
                            console.log(elementId, "key");
                            var inputElement = $('#' + elementId);
                            inputElement.addClass('border-danger');  
                            inputElement.next('p').addClass('text-danger').html(value[0]);
                        });
                    }
                    spinner.hide(); // Hide spinner after 3 seconds
            button.prop('disabled', false); 
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX request failed:", error); 
            }
        });
    });
    
    
    $(document).ready(function() {
        $('#first_name').on('input', function() {
            $('#first_name').removeClass('border-danger').html('');
        });
        $('#last_name').on('input', function() {
            $('#last_name').removeClass('border-danger').html('');
        });
        $('#email').on('input', function() {
            $('#email').removeClass('border-danger').html('');
        });
        $('#phone_number').on('input', function() {
            $('#phone_number').removeClass('border-danger').html('');
        });
        $('#city').on('input', function() {
            $('#city').removeClass('border-danger').html('');
        });
        $('#state').on('input', function() {
            $('#state').removeClass('border-danger').html('');
        });
        $('#address').on('input', function() {
            $('#address').removeClass('border-danger').html('');
        });
       
    });
    
    
    function toggleButtonState() {
        var phoneNumber = $('#phone_number').val();
        phoneNumber = phoneNumber.replace(/[^0-9]/g, '').slice(0, 12);
        if(phoneNumber[0] == '0'){
            $('#phone_number').addClass('border-danger');
            $('#phone_number').siblings('p').addClass('text-danger').html("Phone number can't start with 0.");
            
        }else{
            $('#phone_number').siblings('p').addClass('text-danger').html("");
            $('#phone_number').removeClass('border-danger').html('');
        }
        $('#phone_number').val(phoneNumber);
    }
    $('#phone_number').on('input', function() {
        toggleButtonState();
    }); 
    
    })
    
    
    
</script>
@endsection