<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Website as Website;
use App\Http\Controllers\RuBookingController as RuBookingController;
use App\Http\Controllers\RuLiveNotificationWebhookController as RuLiveNotificationWebhookController;


Route::get('/', [Website\HomeController::class,'index'])->name('index');
Route::get('/property-list', [Website\HomeController::class, 'propertyList'])->name('property-list');
Route::get('/landing/page/{slug}', [Website\HomeController::class, 'landing'])->name('landing.page');
Route::post('/landingenquire/submit', [Website\HomeController::class, 'landingenquireSave'])->name('landingenquire');
Route::get('/download-brochure/{id}/{pType}', [Website\HomeController::class, 'downloadBrochure'])->name('download.brochure');
Route::post('/enquire', [Website\HomeController::class, 'enquireSave'])->name('enquire');


Route::get('blog', [Website\HomeController::class, 'blogs'])->name('blog');
Route::get('blog/detail/{slug}', [Website\HomeController::class, 'blogDetail'])->name('blog.detail');
Route::get('faq', [Website\HomeController::class,'faq'])->name('faq');
Route::get('terms/condition', [Website\HomeController::class,'termsCondition'])->name('terms.condition');
Route::get('privacy/policy', [Website\HomeController::class,'privacyPolicy'])->name('privacy.policy');
Route::get('refund/policy', [Website\HomeController::class,'refundPolicy'])->name('refund.policy');

Route::get('aboutus', [Website\AboutusController::class,'aboutUs'])->name('about.us');
Route::get('/listproperty', [Website\ListpropertyController::class,'listProperty'])->name('list.property');
Route::post('/list-your-property/form/submit', [Website\ListpropertyController::class, 'store'])->name('list.property.submit');
Route::get('captcha', [Website\ListpropertyController::class, 'refreshCaptcha'])->name('refresh.captcha');

Route::get('/property-detail/{ptype}/{slug}', [Website\HomeController::class, 'propertyDetail'])->name('property-detail');
Route::get('/get/ajax/property/price', [Website\HomeController::class, 'PropertyPriceFilter']);
Route::any('/razorpay/webhook/callback', [RazorpayController::class, 'handleWebhookCallBack'])->name('handle.razorpay.callback');
//--------Rental United-------------------------------------//
Route::get('set/booking/webhook', [RuBookingController::class,'setBookingHandlerAPi']);
Route::get('set/live/notification/url', [RuLiveNotificationWebhookController::class,'setLiveNotificationWebhook']);
Route::get('contactus', [Website\ContactusController::class,'contactus'])->name('contactus.form');
Route::post('contactus/submit', [Website\ContactusController::class,'contactussubmit'])->name('contactus.submit');
Route::get('offers', [Website\HomeController::class,'coupen'])->name('coupen');

Route::get('/quotation/detail/{id}', [Website\BookingQuotationController::class, 'bookingQuotationDetail'])->name('booking.quotation.detail');
Route::get('/quotation-property-detail/{ptype}/{slug}', [Website\BookingQuotationController::class, 'quotationPropertyDetail'])->name('quotation-property-detail');
Route::get('/quotation-property-book/{ptype}/{slug}', [Website\BookingQuotationController::class, 'bookProperty'])->name('quotation-property-book');

Route::get('/property-book', [Website\WebBookingController::class, 'bookProperty'])->name('property-book');
Route::post('property-booking-payment', [Website\WebBookingController::class, 'savePropertyBookingWebsite'])->name('property-booking-payment');
Route::get('/razorpay-payment-success', [Website\WebBookingController::class, 'handlePaymentBookingWebsite'])->name('property-booking-update');
Route::get('thankyou', [Website\WebBookingController::class, 'thankYouPage'])->name('payment.thankYou');
Route::get('payment-failure', [Website\WebBookingController::class, 'PaymentFaild'])->name('payment-failure');
Route::post('/booking/apply/coupon/code', [Website\WebBookingController::class, 'applyBookingCouponCode'])->name('booking.apply.coupon.code');

Route::get('/booking/list', [Website\WebBookingController::class, 'manageBookingList'])->name('manage.booking');
Route::post('/send-otp', [Website\WebBookingController::class, 'sendOtp'])->name('send.otp');
Route::post('/verify-otp', [Website\WebBookingController::class, 'verifyOtp'])->name('verify.otp');
Route::post('/check-booking', [Website\WebBookingController::class, 'checkBooking'])->name('check.booking');

Route::get('/DayOfArrivalEmailCommandJob', function () {
    Artisan::call("DayOfArrivalEmailCommandJob");
   /// dd('success.');
});
Route::get('/DayOfDepartureEmailCommandJob', function () {
    Artisan::call("DayOfDepartureEmailCommandJob");
    //dd('success.');
});

Route::get('/create-invoice', function () {
    Artisan::call("CreateInvoiceEmailCommandJob");
    dd('Invoice generated successfully.');
});