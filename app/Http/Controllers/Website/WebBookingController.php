<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TblHomeBanner;
use App\Models\TblLocation;
use App\Models\TblCollection;
use App\Models\TblHomeUnit;
use App\Models\TblHomeMultiUnit;
use App\Models\TblHomeReview;
use App\Models\TblBlog;
use App\Models\TblTermsandCondition;
use App\Models\TblPrivacyPolicy;
use App\Services\PropertyService;
use App\Models\TblFaqCategory;
use App\Models\TblFaq;
use App\Http\Controllers\MinStayController;
use App\helper\MasterHelper;
use App\Models\PropertyBooking;
use App\Models\RuPropertyPrice;
use App\Models\TblUnitMultiunit;
use App\Services\PropertyFetureData;
use Illuminate\Support\Facades\Validator;
use App\Models\BookingQuotation;
use App\Models\PropertyBookingPaymentRequest;
use App\Models\DiscountCouponCodeMapping;
use App\Services\RazorpayService;
use App\Models\TblBookingVerify;
use App\Mail\BookingConfirmationEmail;
use Mail;
use DB;
use Carbon\Carbon;
class WebBookingController extends Controller
{
    protected $propertyFeatureData;
    protected $propertyService;
    protected $razorpayService;

    public function __construct(PropertyFetureData $propertyFeatureData, RazorpayService $razorpayService){
        $this->propertyFeatureData = $propertyFeatureData;
        $this->propertyService = new PropertyService();
        $this->razorpayService = $razorpayService;
    }

    public function bookProperty(Request $request){
        //dd($request);
        $termsandCondition = TblTermsandCondition::first();
        $noOfGuest =  $request->input('adults', 1);
        $no_of_nights = $request->tot_no_of_days;
        $checkinDate = $request->checkin;
        $checkOutDate = $request->checkout;

        $ptype = $request->ptype;
        $slug = $request->slug;

        $property =  $this->propertyService->getPropertyDetailBySlug(['checkin_date'=>$checkinDate, 'checkout_date'=>$checkOutDate, 'pType'=>$ptype, 'slug'=>$slug]);
       //dd()
        $price =  $base_price =   $base_price_with_other_charges = $property->price;
            $price_per_night = $property->per_night_price;
            $extra_guest_charge = 0;
            if($noOfGuest >$property->guests_included && $noOfGuest <= $property->maximum_number_of_guests){
                if($property->maximum_number_of_guests == $noOfGuest){
                    $extra_no_of_guest = $property->maximum_number_of_guests - $property->guests_included;
                }
                else{
                    $extra_no_of_guest = $property->maximum_number_of_guests - $noOfGuest;
                }
                $extra_guest_charge = $extra_no_of_guest*$property->extra_guest_charges*$no_of_nights;
                $price = $price + $extra_guest_charge;
                $base_price_with_other_charges = $base_price_with_other_charges + $extra_guest_charge;
            }
            
            $tax = 12;
            $total_additional_charges =0;
            $additionalCharges = array();
            $additional_charges_name = "";
            if($property->additionalCharge){
                foreach($property->additionalCharge as $akey=>$avalue){
                    if($avalue->type_option=='Per_Night'){
                        
                        $price =  $price + $avalue->price*$no_of_nights;
                        $total_additional_charges =  $total_additional_charges + $avalue->price*$no_of_nights;
                        $property->additionalCharge[$akey]->final_additional_charge = $avalue->price*$no_of_nights;
                        $additional_charges_name = $avalue->name;
                    }
                    else{
                        $price =  $price + $avalue->price;
                        $total_additional_charges =  $total_additional_charges + $avalue->price;
                        $property->additionalCharge[$akey]->final_additional_charge = $avalue->price*$no_of_nights;
                        $additional_charges_name = $avalue->name;
                    }
                }
                $additionalCharges = $property->additionalCharge;
            }
            $price = $price - $request->discountAmount;
            
            $per_night_price = $price/$no_of_nights;
            $getAppliedGst  = getAppliedGst($per_night_price);
            if($getAppliedGst){
                $precentageAmount = ($price*$getAppliedGst->gst_percentage)/100;
                $tax_amount = $precentageAmount;
                $tax = $getAppliedGst->gst_percentage;
                $price = $tax_amount + $price;
            }
            //$total_price_multiple = $per_night_price * $request->tot_no_of_days;
          //dd($price);
          
        
            $requestParameters = [
                'adultsCount'=>$request->adults,
                'website_markup_price'=>$request->website_markup_price,
                'childrenCount'=>$request->children,
                'ci_date'=>$request->checkin,
                'co_date'=>$request->checkout,
                'tot_no_of_days'=>$request->tot_no_of_days,
                'base_price' => round($base_price),
                'extra_guest_charge' => round($property->extra_guest_charges*$request->extraGuest),
                'total_extra_guest_charge' => round($extra_guest_charge),
                'total_price' => round($price),
                'tax_amount' => number_format(round($tax_amount)),
                'tax' => $tax,
                'num_formatted_tot_price' => number_format(round($price)),
                'total_price_multiple' => number_format(round($base_price)),
                'additional_charges_name' => $additional_charges_name,
                'price_per_night' => $price_per_night,
                'price_per_night_num_formatted' => number_format(round($price_per_night)),
                'per_night_price' => round($price_per_night),
                'formatted_base_price' => number_format(round($base_price)),
                'formatted_total_taxable_amount' => number_format(round($tax_amount)),
                'additionalCharges' => $additionalCharges,
                'amountBeforeTax' => round($base_price_with_other_charges),
                'total_additional_charges' => round($total_additional_charges),
                'tot' => number_format(round($base_price_with_other_charges) + round($tax_amount) + $total_additional_charges),
                'extraGuest' => $request->extraGuest,
                'discountCode' => $request->discountCode,
                'discountAmount' => $request->discountAmount ?? 0.00,  
            ];
        // dd($requestParameters);
        $totalReviews = $property->homeReviews->count();
        return view('website.booking.property-booking', compact('property', 'totalReviews', 'termsandCondition', 'requestParameters'))->with('message', 'Listed successfully.');
        
    }

    /* Property Booking  */
    public function savePropertyBookingWebsite(Request $request){
       
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'country_code' => 'required',
            'phone_number' => 'required|digits_between:6,12',
            'email' => 'required|email',
            'state' => 'required',
            'city' => 'required',
        ]);
         
         
        if($validator->passes()){
            //$amount = $request->total_price;
            $amount = $request->total_price/2;
            $orderId = $this->razorpayService->createOrder((integer)$amount);


        //  $homeDetail = TblHome::where('id', $request->property_id)->first();

            if ($request->ptype == 'unit'){
                $homeDetail = TblHomeUnit::where('id', $request->property_id)->first();
            }
            if($request->ptype == 'multiunit') {
                $homeDetail = TblHomeMultiUnit::where('id', $request->property_id)->first();
            }

        //dd($homeDetail);

            $propertyBooking = new PropertyBooking();
            $propertyBooking->location_id = $homeDetail->location_id;
            $propertyBooking->property_id = $request->property_id;
            $propertyBooking->razorpay_order_id = $orderId;
            $propertyBooking->total_amount = $request->base_price;

            if($request->discountCode && $request->discountAmount){
                $propertyBooking->discount_amount = $request->discountAmount;
                $propertyBooking->applied_discount_coupon = $request->discountCode;
            }
            $propertyBooking->payable_amount = filter_var($request->num_formatted_tot_price, FILTER_SANITIZE_NUMBER_INT); 
            if($request->additionalChargesAmount){
                //$propertyBooking->additional_charges_detail = json_encode($bookingDetail['additionalCharges']);
                $propertyBooking->tot_additional_charge = $request->additionalChargesAmount;
            }

            $propertyBooking->tax_amount = filter_var($request->formatted_total_taxable_amount, FILTER_SANITIZE_NUMBER_INT);
            $propertyBooking->booking_id = rand(10000000, 99999999);
            $propertyBooking->booking_status = 'Pending';
            $propertyBooking->booking_created_by = 'admin';
            $propertyBooking->type = 'location';
            $propertyBooking->no_of_children = $request->childrenCount;
            $propertyBooking->website_markup_price = $request->website_markup_price;
            $propertyBooking->customer_name = $request->first_name . ' ' . $request->last_name;
            $propertyBooking->customer_email = $request->email;
            $propertyBooking->customer_number = $request->phone_number;
            $propertyBooking->no_of_adult = $request->adultsCount;
            $propertyBooking->customer_detail = json_encode(array('first_name'=>$request->first_name, 'last_name'=>$request->last_name, 'email'=>$request->email , 'country_code'=>$request->country_code, 'mobile_number'=>$request->phone_number, 'state'=>$request->state, 'city'=>$request->city , 'address'=>$request->address));
            $propertyBooking->checkin_date = date('Y-m-d', strtotime($request->ci_date));
            $propertyBooking->checkout_date = date('Y-m-d', strtotime($request->co_date)); 
            $propertyBooking->per_night_price = str_replace(',', '', $request->price_per_night_num_formatted);
            $propertyBooking->no_of_nights = $request->tot_no_of_days;
            $propertyBooking->tax = $request->tax;
            // $propertyBooking->channel = 'Website';
            $propertyBooking->channel = $request->channel;
            $propertyBooking->booking_quotation_id = $request->booking_quotation_id ?? 0;
        
            $propertyBooking->pType = $request->ptype;
            $propertyBooking->base_price = $request->base_price;
            $propertyBooking->taxable_amount = filter_var($request->formatted_total_taxable_amount, FILTER_SANITIZE_NUMBER_INT);
            //  $propertyBooking->user_id = Auth::guard('users')->id();
            $propertyBooking->save();
            DB::table('booking_guest_ids')->insert(['property_booking_id'=>$propertyBooking->id,'name'=>$request->first_name.' '.$request->last_name, 'email'=>$request->email, 'mobile_no'=>$request->phone_number]);
            DB::table('tbl_leads')->insert(['name'=>$request->first_name.' '.$request->last_name,'date'=> date('Y-m-d'), 'email'=>$request->email, 'mobile'=>$request->phone_number,'booking_id'=>$propertyBooking->booking_id,'stage'=>'Booked']);
            $property  = $propertyBooking->load('property')->property;
            $razorpayId = config('services.razorpay.key');
            return response()->json([
                'status' => true,
                'orderId' => $orderId,
                'razorpayId' => $razorpayId,
                'amount' => $amount,
                'message' => "Property Booked Successfully",
            ]);

        }
        else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ]);
        }    
    }
    
    
    public function manageBookingList(Request $request)
{
    $mobile = base64_decode($request->mobile);
    $booking_id = base64_decode($request->booking_id);
    $booking = PropertyBooking::where('property_booking_status', 'Confirmed')
        ->where('customer_number', $mobile)
        ->where('booking_id', $booking_id)
       // ->whereDate('checkin_date', '>=', now())
        ->whereIn('channel', ['Website', 'Quotation'])
        ->first();
    if (!$booking){
         abort(404);
     } 

    // Attach property details
    if ($booking->pType === 'unit') {
        $property = TblHomeUnit::with(['imagesWebsite', 'locationData'])
            ->where('id', $booking->property_id)
            ->first();
    } else {
        $property = TblHomeMultiUnit::with(['imagesWebsite', 'locationData'])
            ->where('id', $booking->property_id)
            ->first();
    }

    $booking->property_details = $property;

    $record = TblBookingVerify::where('customer_number', $mobile)
        ->where('end_date', '>=', Carbon::now()) 
        ->first();
    if (!$record) {
        return view('website.booking.list', [
            'booking' => $booking,
            'expired' => true,
        ]);
    }
    return view('website.booking.list', compact('booking'));
}


    

public function sendOtp(Request $request)
{

    $request->validate([
        'mobile' => 'required',
        'booking_id' => 'required'
    ]);
     $bookingExists = PropertyBooking::where('property_booking_status','Confirmed')
        ->where('booking_id', $request->booking_id)
        ->where('customer_number', $request->mobile)
        ->whereIn('channel', ['Website', 'Quotation'])
        ->exists();    

    if (!$bookingExists) {
        return response()->json([
            'status' => false,
            'message' => 'Incorrect details provided. Please try again.'
        ], 404);
    }
    $otp = rand(100000, 999999);
    TblBookingVerify::updateOrCreate(
        ['customer_number' => $request->mobile],
        [
            'otp' => $otp,
            'booking_id' => $request->booking_id,
            'start_date' => now(),
            'end_date' => now()->addMinutes(5), 
            'otp_verified' => 0
        ]
    );

    $fullMobileNumber = $request->country_code . $request->mobile;
    $bravoResponse = $this->sendOtpViaBravo($fullMobileNumber, $otp);
    if (isset($bravoResponse['error'])) {
        return response()->json([
            'status' => false,
            'message' => 'Failed to send OTP. ' . $bravoResponse['error']
        ], 500);
    }
    return response()->json([
        'status' => true,
        'message' => "OTP sent successfully."
    ]);
}




public function verifyOtp(Request $request)
{
    $request->validate([
        'mobile' => 'required',
        'otp' => 'required'
    ]);

    $record = TblBookingVerify::where('customer_number', $request->mobile)
        ->where('otp', $request->otp)
        ->where('booking_id', $request->booking_id)
        ->where('end_date', '>=', Carbon::now()) 
        ->first();

    if (!$record) {
        return response()->json([
            'status' => false,
            'message' => 'Invalid OTP.'
        ], 401);
    }

    // Mark as verified (optional)
    $record->otp_verified = 1;
    $record->save();

    return response()->json([
        'status' => true,
        'message' => 'OTP verified successfully.',
        'redirect_url' => route('manage.booking', ['mobile' => base64_encode($request->mobile), 'booking_id' => base64_encode($request->booking_id)])
    ]);
}





    public function handlePaymentBookingWebsite(Request $request){
        $propertyBooking_data  = PropertyBooking::with('property')->where('razorpay_order_id', $request->razorpay_order_id)->first();
        $ruId = '';
        if($propertyBooking_data->pType == 'unit'){
            $home = TblHomeUnit::where('id', $propertyBooking_data->property_id)->first();
            $ruId = $home->ru_property_id;
        }
        else{
            $home = TblHomeMultiUnit::where('id', $propertyBooking_data->property_id)->first();
            $ruId = $home->ru_property_id;
        }
        $propertyBooking_data->update([
            'payment_status' => 'Paid',
            'booking_status' => 'paid',   
            //'paid_amount' => $propertyBooking_data->payable_amount,   
            'paid_amount' => $propertyBooking_data->payable_amount/2, 
            'property_booking_status' => 'Confirmed',
            'transcation_id' => $request->razorpay_payment_id,
        ]);
        BookingQuotation::where('id', $propertyBooking_data->booking_quotation_id)->update(['booking_status'=>'Booked']);
        
        $propertyBooking_data  = PropertyBooking::with('property')->where('razorpay_order_id', $request->razorpay_order_id)->first();
        $customerDetail = json_decode($propertyBooking_data->customer_detail);
        
        $detail = new PropertyBookingPaymentRequest();
        $detail->booking_request_id = rand(10000000, 99999999);
        $detail->property_booking_id = $propertyBooking_data->id;
        $detail->name = $propertyBooking_data->customer_name;
        $detail->email = $customerDetail->email;
        $detail->amount = $propertyBooking_data->payable_amount/2;
        $detail->mobile_no = $propertyBooking_data->mobile_number;
        $detail->payment_mode = 'Razorpay';
        $detail->booking_request_status = 'Payment Received';
        $detail->note = 'Booking from website';
        $detail->save();
   
       /// dd($ruId);
        // blockPropertyAvailabilityInRu(
        //     $ruId, 
        //     date('Y-m-d', strtotime($propertyBooking_data->checkin_date)), 
        //     date('Y-m-d', strtotime($propertyBooking_data->checkout_date))
        // );
        return response()->json([
            'status' => true,
            'orderId' => base64_encode($request->razorpay_order_id),
            'message' => "Payment successful",
        ]);

    }

    public function thankYouPage(Request $request){
        $orderId = $request->query('orderId');
        $razorpay_order_id = base64_decode($orderId);
        $PropertyBooking_data  = PropertyBooking::where('razorpay_order_id', $razorpay_order_id)->first();
       
        if ($PropertyBooking_data->pType == 'unit'){
            $homeDetail = TblHomeUnit::with('imagesWebsite')->where('id', $PropertyBooking_data->property_id)->first();
        }
        if($PropertyBooking_data->pType == 'multiunit') {
            $homeDetail = TblHomeMultiUnit::with('imagesWebsite')->where('id', $PropertyBooking_data->property_id)->first();
        }
        
       // dd($homeDetail);
        
        $PropertyBooking_data->property = $homeDetail;
        $PropertyBooking_data->home = $homeDetail;
        
        // $ruResponse = MasterHelper::makeXmlRequest(reservationXmlRequest($PropertyBooking_data, $homeDetail));
       
        // if(isset($ruResponse['data']['ReservationID'])  && $ruResponse['data']['ReservationID'] !="0"){
        //     PropertyBooking::where('id', $PropertyBooking_data->id)->update(['ru_booking_id'=>$ruResponse['data']['ReservationID'], 'booking_id'=>$ruResponse['data']['ReservationID'], 'is_pushed_on_ru'=>1]);

        // }
        
        blockPropertyAvailabilityInRuWebsite($homeDetail->ru_property_id, date('y-m-d', strtotime($PropertyBooking_data->checkin_date)) , date('y-m-d', strtotime($PropertyBooking_data->checkout_date)));
        if (is_string($PropertyBooking_data->customer_detail)) {
            $customerDetails = json_decode($PropertyBooking_data->customer_detail, true);
        } else {
            $customerDetails = $PropertyBooking_data->customer_detail; // Assume it's already an array
        }
        $email = is_array($customerDetails) ? $customerDetails['email'] : $customerDetails->email;
       
        /// Mail::to($email)->send(new BookingConfirmationEmail(array('bookingDetail'=>$PropertyBooking_data, 'id'=>$PropertyBooking_data->id, 'type'=>'customer')));
    
       
        // dd($ruResponse);
        
        $booking  = PropertyBooking::where('razorpay_order_id', $razorpay_order_id)->first();
        // $ruResponse = MasterHelper::makeXmlRequest(reservationXmlRequest($booking));
        if(isset($ruResponse['data']['ReservationID'])  && $ruResponse['data']['ReservationID'] !="0"){
            PropertyBooking::where('id', $booking->id)->update(['booking_id'=>$ruResponse['data']['ReservationID']]);
        }
        else{
         // PropertyBooking::where('id', $booking->id)->update(['ru_response'=>json_encode($ruResponse, true)]); 
        }
        return view('website.booking.thankyou', compact('PropertyBooking_data'));
        
    }
    
    public function PaymentFaild(Request $request)
    {
        return view('website.booking.payment-failed');
    }
    

    public function applyBookingCouponCode(Request $request){
        try{
            $currDate = date('Y-m-d');
            $checkin_date = date('Y-m-d', strtotime($request->checkin_date));
            $checkout_date = date('Y-m-d', strtotime($request->checkout_date));
            $detail = DiscountCouponCodeMapping::with('discountCoupon')->where('code', $request->coupon_code)->first();
          
            if($detail){
            $bookingCount = PropertyBooking::where('applied_discount_coupon', $request->coupon_code)
                ->where('property_booking_status', 'Confirmed')
                ->count();
                if ($bookingCount >= $detail->discountCoupon->use_limit) {
                    return response()->json([
                        'status' => false,
                        'message' => "Invalid Coupon!",
                    ], 200);
                }
                else{

                if($detail->discountCoupon->status==1){
                    if($detail->discountCoupon->start_date <=$currDate && $detail->discountCoupon->end_date >=$currDate){
                        if($detail->discountCoupon->stay_date_from && $detail->discountCoupon->stay_date_to){
                            if($detail->discountCoupon->stay_date_from <=$checkin_date && $detail->discountCoupon->stay_date_to >=$checkout_date){
                                if($detail->discountCoupon->property_id){
                                    if(in_array($request->propertyId, $detail->discountCoupon->property_id)){
                                        if ($detail->discountCoupon->discount_type == 'flat') {
                                            // Flat discount - Compare directly
                                            if ($request->amountBeforeTax > $detail->discountCoupon->discount) {
                                                return response()->json([
                                                    'status' => true,
                                                    'message' => "Success (flat)",
                                                    'discount' => $detail->discountCoupon->discount,
                                                    'discount_type' => $detail->discountCoupon->discount_type,
                                                    'discount_amount' => $detail->discountCoupon->discount,
                                                ], 200);
                                            } else {
                                                return response()->json([
                                                    'status' => false,
                                                    'message' => "Amount must be greater than the discount value to apply this coupon.",
                                                ], 200);
                                            }
                                        } else {
                                            // Percentage discount - calculate the actual discount amount
                                            $discountAmount = $request->amountBeforeTax * ($detail->discountCoupon->discount / 100);
                                            if ($request->amountBeforeTax > $discountAmount) {
                                                return response()->json([
                                                    'status' => true,
                                                    'message' => "Success (flat)",
                                                    'discount' => $detail->discountCoupon->discount,
                                                    'discount_type' => $detail->discountCoupon->discount_type,
                                                    'discount_amount' => $detail->discountCoupon->discount,
                                                ], 200);
                                            } else {
                                                return response()->json([
                                                    'status' => false,
                                                    'message' => "Amount must be greater than the discount value to apply this coupon.",
                                                ], 200);
                                            }
                                        }
                                    }
                                    else{
                                        return response()->json([
                                            'status' => false,
                                            'message' => "Invalid Coupon!",
                                        ], 200);
                                    }
                                }
                                else{
                                    if ($detail->discountCoupon->discount_type == 'flat') {
                                        // Flat discount - Compare directly
                                        if ($request->amountBeforeTax > $detail->discountCoupon->discount) {
                                            return response()->json([
                                                'status' => true,
                                                'message' => "Success (flat)",
                                                'discount' => $detail->discountCoupon->discount,
                                                'discount_type' => $detail->discountCoupon->discount_type,
                                                'discount_amount' => $detail->discountCoupon->discount,
                                            ], 200);
                                        } else {
                                            return response()->json([
                                                'status' => false,
                                                'message' => "Amount must be greater than the discount value to apply this coupon.",
                                            ], 200);
                                        }
                                    } else {
                                        // Percentage discount - calculate the actual discount amount
                                        $discountAmount = $request->amountBeforeTax * ($detail->discountCoupon->discount / 100);
                                        if ($request->amountBeforeTax > $discountAmount) {
                                            return response()->json([
                                                'status' => true,
                                                'message' => "Success (flat)",
                                                'discount' => $detail->discountCoupon->discount,
                                                'discount_type' => $detail->discountCoupon->discount_type,
                                                'discount_amount' => $detail->discountCoupon->discount,
                                            ], 200);
                                        } else {
                                            return response()->json([
                                                'status' => false,
                                                'message' => "Amount must be greater than the discount value to apply this coupon.",
                                            ], 200);
                                        }
                                    }
                                }
                            }
                            else{
                                return response()->json([
                                    'status' => false,
                                    'message' => "Invalid Coupon!",
                                ], 200);
                            }
                        }
                        else{
                            if($detail->discountCoupon->property_id){
                                if(in_array($request->propertyId, $detail->discountCoupon->property_id)){
                                    if ($detail->discountCoupon->discount_type == 'flat') {
                                        // Flat discount - Compare directly
                                        if ($request->amountBeforeTax > $detail->discountCoupon->discount) {
                                            return response()->json([
                                                'status' => true,
                                                'message' => "Success (flat)",
                                                'discount' => $detail->discountCoupon->discount,
                                                'discount_type' => $detail->discountCoupon->discount_type,
                                                'discount_amount' => $detail->discountCoupon->discount,
                                            ], 200);
                                        } else {
                                            return response()->json([
                                                'status' => false,
                                                'message' => "Amount must be greater than the discount value to apply this coupon.",
                                            ], 200);
                                        }
                                    } else {
                                        // Percentage discount - calculate the actual discount amount
                                        $discountAmount = $request->amountBeforeTax * ($detail->discountCoupon->discount / 100);
                                        if ($request->amountBeforeTax > $discountAmount) {
                                            return response()->json([
                                                'status' => true,
                                                'message' => "Success (flat)",
                                                'discount' => $detail->discountCoupon->discount,
                                                'discount_type' => $detail->discountCoupon->discount_type,
                                                'discount_amount' => $detail->discountCoupon->discount,
                                            ], 200);
                                        } else {
                                            return response()->json([
                                                'status' => false,
                                                'message' => "Amount must be greater than the discount value to apply this coupon.",
                                            ], 200);
                                        }
                                    }
                                }
                                else{
                                    return response()->json([
                                        'status' => false,
                                        'message' => "Invalid Coupon!",
                                    ], 200);
                                }
                            }
                            else{
                                if ($detail->discountCoupon->discount_type == 'flat') {
                                    // Flat discount - Compare directly
                                    if ($request->amountBeforeTax > $detail->discountCoupon->discount) {
                                        return response()->json([
                                            'status' => true,
                                            'message' => "Success (flat)",
                                            'discount' => $detail->discountCoupon->discount,
                                            'discount_type' => $detail->discountCoupon->discount_type,
                                            'discount_amount' => $detail->discountCoupon->discount,
                                        ], 200);
                                    } else {
                                        return response()->json([
                                            'status' => false,
                                            'message' => "Amount must be greater than the discount value to apply this coupon.",
                                        ], 200);
                                    }
                                } else {
                                    // Percentage discount - calculate the actual discount amount
                                    $discountAmount = $request->amountBeforeTax * ($detail->discountCoupon->discount / 100);
                                    if ($request->amountBeforeTax > $discountAmount) {
                                        return response()->json([
                                            'status' => true,
                                            'message' => "Success (flat)",
                                            'discount' => $detail->discountCoupon->discount,
                                            'discount_type' => $detail->discountCoupon->discount_type,
                                            'discount_amount' => $detail->discountCoupon->discount,
                                        ], 200);
                                    } else {
                                        return response()->json([
                                            'status' => false,
                                            'message' => "Amount must be greater than the discount value to apply this coupon.",
                                        ], 200);
                                    }
                                }
                                
                            }
                        }
                    }
                    else{
                        return response()->json([
                            'status' => false,
                            'message' => "Invalid Coupon!",
                        ], 200);
                    }
                }
                else{
                    return response()->json([
                        'status' => false,
                        'message' => "Invalid Coupon!",
                    ], 200);
                }
                }     
            }
            else{
                return response()->json([
                    'status' => false,
                    'message' => "Invalid Coupon!",
                ], 200);
            }
        }
        catch(Exception $e){
            return response()->json([
                'status' => false,
                'message' => "Internal Error",
                'error' => $e->getMessage(),
            ], 200);
        }
    }
}