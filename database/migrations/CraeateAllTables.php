<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // admins table
        Schema::create('admins', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('parent_user_id')->nullable();
            $table->string('name', 255)->nullable();
            $table->string('email', 255);
            $table->string('mobile_no', 30)->nullable();
            $table->string('role', 30)->nullable();
            $table->integer('role_id')->nullable();
            $table->boolean('status')->default(1);
            $table->text('password');
            $table->string('contact_person', 255)->nullable();
            $table->text('address')->nullable();
            $table->integer('state_id')->nullable();
            $table->string('state_name', 50)->nullable();
            $table->integer('city_id')->nullable();
            $table->string('city_name', 50)->nullable();
            $table->string('gst', 255)->nullable();
            $table->text('sale_plan')->nullable();
            $table->longText('note')->nullable();
            $table->text('remember_token')->nullable();
            $table->timestamps();
        });

        // booking_enquiries table
        Schema::create('booking_enquiries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('user_id')->nullable();
            $table->integer('parent_user_id')->nullable();
            $table->integer('location_id');
            $table->integer('property_id');
            $table->integer('no_of_guest');
            $table->integer('no_of_night');
            $table->string('name', 255)->nullable();
            $table->string('phone_no', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('enquiry_message', 500)->nullable();
            $table->decimal('total_amount', 10, 2)->nullable();
            $table->string('checkin_date', 255)->nullable();
            $table->string('checkout_date', 255)->nullable();
            $table->enum('enquiry_status', ['Requested', 'Available', 'Unavailable'])->default('Requested');
            $table->enum('email_status', ['Sent', 'Pending'])->default('Pending');
            $table->string('payment_link', 255)->nullable();
            $table->enum('payment_status', ['Pending', 'Payment Received'])->default('Pending');
            $table->tinyInteger('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });

        // booking_guest_ids table
        Schema::create('booking_guest_ids', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('property_booking_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('sub_user_id')->nullable();
            $table->string('name', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('mobile_no', 255)->nullable();
            $table->string('id_proof_img', 255)->nullable();
            $table->date('checkin_date')->nullable();
            $table->date('checkout_date')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
            $table->date('dob')->nullable();
            $table->date('anniversary')->nullable();
        });

        // booking_quotations table
        Schema::create('booking_quotations', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id')->nullable();
            $table->integer('parent_user_id')->nullable();
            $table->integer('location_id')->nullable();
            $table->string('first_name', 255)->nullable();
            $table->string('last_name', 255)->nullable();
            $table->string('mobile_number', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->date('checkin_date');
            $table->date('checkout_date');
            $table->integer('no_of_nights');
            $table->integer('no_adults')->nullable();
            $table->integer('no_children')->nullable();
            $table->integer('guest_included_count');
            $table->string('validity', 100)->nullable();
            $table->integer('is_email_sent')->default(0);
            $table->enum('booking_status', ['Not Booked', 'Booked', 'Cancelled'])->default('Not Booked');
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });

        // booking_quotation_properties table
        Schema::create('booking_quotation_properties', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('booking_quotation_id');
            $table->integer('property_id');
            $table->string('property_name', 1000)->nullable();
            $table->enum('pType', ['standalone', 'unit', 'multiunit'])->default('standalone');
            $table->float('basePrice', 10, 2)->nullable();
            $table->integer('price');
            $table->decimal('total_amount', 10, 2)->nullable();
            $table->decimal('tax_amount', 10, 2)->nullable();
            $table->decimal('taxable_amount', 10, 2);
            $table->decimal('addon_total_amount', 10, 2)->nullable();
            $table->decimal('addon_discount_amount', 10, 2)->nullable();
            $table->text('additional_charges_detail')->nullable();
            $table->integer('gst')->nullable();
            $table->decimal('gst_amount', 10, 2);
            $table->decimal('per_night_price', 10, 2)->nullable();
            $table->decimal('payable_amount', 10, 2)->nullable();
            $table->decimal('discountAmount', 10, 2)->nullable();
            $table->decimal('adOnsDiscountAmount', 10, 2)->nullable();
            $table->decimal('extra_guest_charge', 10, 2)->nullable();
            $table->enum('booking_status', ['Booked', 'Not Booked', 'Cancelled']);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });

        // cancellation_slabs table
        Schema::create('cancellation_slabs', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('home_id')->nullable();
            $table->integer('slab_from');
            $table->integer('slab_to');
            $table->float('slab', 10, 2)->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
            $table->enum('pType', ['standalone', 'unit', 'multiunit'])->default('standalone');
            $table->integer('unit_id')->nullable();
            $table->integer('multi_unit_id')->nullable();
        });

        // cities table
        Schema::create('cities', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('state_id')->nullable();
            $table->string('city_name', 255);
            $table->tinyInteger('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });

        // discount_coupons table
        Schema::create('discount_coupons', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('coupon_code', 100)->nullable();
            $table->string('title', 255)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->tinyInteger('is_offer_valid_only_for_first_time')->default(0);
            $table->enum('user_type', ['single', 'multiple'])->default('multiple');
            $table->integer('use_limit')->nullable();
            $table->enum('discount_type', ['percentage', 'flat'])->nullable();
            $table->integer('discount')->nullable();
            $table->enum('generated_coupon_code_by', ['self', 'auto'])->default('auto');
            $table->integer('coupon_valid_on_min_no_of_nights')->nullable();
            $table->decimal('coupon_valid_on_min_total_booking_amount', 8, 2)->nullable();
            $table->date('stay_date_from')->nullable();
            $table->date('stay_date_to')->nullable();
            $table->text('property_type_id')->nullable();
            $table->text('property_id')->nullable();
            $table->text('term_and_conditions')->nullable();
            $table->string('prefix', 100)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
            $table->string('code', 100)->nullable();
        });

        // discount_coupon_code_mappings table
        Schema::create('discount_coupon_code_mappings', function (Blueprint $table) {
            $table->increments('id');
            $table->string('code', 100)->nullable();
            $table->integer('discount_coupon_id');
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });

        // failed_jobs table
        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('uuid', 255)->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });

        // home_additional_charges table
        Schema::create('home_additional_charges', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 100)->nullable();
            $table->float('price')->nullable();
            $table->integer('home_id')->nullable();
            $table->integer('gst')->nullable();
            $table->integer('display_on_website')->default(0);
            $table->integer('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
            $table->enum('pType', ['standalone', 'unit', 'multiunit'])->default('standalone');
            $table->enum('type_option', ['Per_Night', 'Per_Stay'])->nullable();
            $table->integer('unit_id')->nullable();
            $table->integer('multi_unit_id')->nullable();
        });

        // home_owner_details table
        Schema::create('home_owner_details', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('home_id')->nullable();
            $table->string('name', 100)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('mobile_no', 100)->nullable();
            $table->string('user_name', 100)->nullable();
            $table->string('password', 100)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });


        // password_reset_tokens table
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email', 255)->primary();
            $table->string('token', 255);
            $table->timestamp('created_at')->nullable();
        });



        // property_bookings table
        Schema::create('property_bookings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('booking_id', 255)->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('parent_user_id')->nullable();
            $table->integer('location_id');
            $table->integer('property_id');
            $table->string('property_name', 1000)->nullable();
            $table->string('razorpay_order_id', 255)->nullable();
            $table->decimal('total_amount', 10, 2)->nullable();
            $table->decimal('payable_amount', 10, 2)->nullable();
            $table->decimal('paid_amount', 10, 2)->default(0.00);
            $table->decimal('tax_amount', 10, 2)->nullable();
            $table->decimal('discount_amount', 10, 2)->nullable();
            $table->string('transcation_id', 800)->nullable();
            $table->text('customer_detail')->nullable();
            $table->integer('no_of_adult')->nullable();
            $table->integer('no_of_children')->nullable();
            $table->enum('provider', ['stripe', 'razorpay', 'paypal', 'cashfee', 'payu'])->nullable();
            $table->enum('booking_status', ['pending', 'paid', 'declined'])->nullable();
            $table->integer('booking_quotation_id')->default(0);
            $table->enum('booking_created_by', ['admin', 'user', 'ru'])->nullable();
            $table->date('checkin_date')->nullable();
            $table->date('checkout_date')->nullable();
            $table->string('type', 255)->default('Property');
            $table->tinyInteger('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
            $table->string('booking_from', 30)->nullable();
            $table->string('ru_booking_status', 100)->nullable();
            $table->integer('is_blocking_hour')->default(1);
            $table->text('additional_charges')->nullable();
            $table->string('invoice', 500)->nullable();
            $table->string('channel', 100)->nullable();
            $table->decimal('per_night_price', 10, 2)->nullable();
            $table->integer('no_of_nights')->nullable();
            $table->integer('tax')->nullable();
            $table->text('additional_charges_detail')->nullable();
            $table->float('additional_charges_discount', 10, 2)->nullable();
            $table->decimal('tot_additional_charge', 10, 2)->nullable();
            $table->decimal('base_price', 10, 2)->nullable();
            $table->decimal('extra_guest_charge', 10, 2)->nullable();
            $table->decimal('taxable_amount', 10, 2)->nullable();
            $table->text('customer_location_detail')->nullable();
            $table->integer('is_company_info')->default(0);
            $table->text('customer_company_info')->nullable();
            $table->string('applied_discount_coupon', 100)->nullable();
            $table->string('invoice_serial_no', 100)->nullable();
            $table->string('invoice_year', 100)->nullable();
            $table->string('invoice_no', 100)->nullable();
            $table->enum('property_booking_status', ['Requested', 'Confirmed', 'Not Confirmed', 'Canceled', 'Send Payment Link'])->default('Requested');
            $table->enum('payment_status', ['Pending', 'Paid'])->default('Pending');
            $table->string('booking_notes', 1000)->nullable();
            $table->string('customer_name', 100)->nullable();
            $table->string('checkin_time', 30)->nullable();
            $table->string('checkout_time', 30)->nullable();
            $table->string('ru_building_id', 100)->nullable();
            $table->integer('room_no')->nullable();
            $table->string('pType', 500)->nullable();
            $table->string('ru_booking_id', 100)->nullable();
            $table->integer('is_pushed_on_ru')->default(0);
            $table->date('old_checkin_date')->nullable();
            $table->date('old_checkout_date')->nullable();
            $table->index(['property_id', 'checkin_date', 'checkout_date']);
        });

        // property_booking_payment_requests table
        Schema::create('property_booking_payment_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('booking_request_id', 255)->nullable();
            $table->integer('property_booking_id');
            $table->string('name', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('mobile_no', 30)->nullable();
            $table->decimal('amount', 10, 2)->nullable();
            $table->enum('payment_mode', ['Payu', 'Cash', 'NEFT', 'Other', 'Razorpay'])->nullable();
            $table->text('note')->nullable();
            $table->enum('booking_request_status', ['Pending', 'Declined', 'Payment Received'])->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
            $table->string('payment_link_id', 255)->nullable();
            $table->string('payment_link', 255)->nullable();
            $table->string('link_status', 255)->nullable();
        });

        // roles table
        Schema::create('roles', function (Blueprint $table) {
            $table->increments('id');
            $table->string('role_name', 100)->nullable();
            $table->string('role_slug', 255)->nullable();
            $table->integer('is_user')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });

        // ru_composition_room_ammenities table
        Schema::create('ru_composition_room_ammenities', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('rindex');
            $table->string('a_name', 255);
            $table->integer('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });

        // ru_locations table
        Schema::create('ru_locations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('ru_location_id');
            $table->string('ru_location_name', 255);
            $table->tinyInteger('active')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });

        // ru_logs table
        Schema::create('ru_logs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('property_id', 255)->nullable();
            $table->integer('error_code')->nullable();
            $table->text('api_request')->nullable();
            $table->string('response_id', 255)->nullable();
            $table->string('api_status', 255)->nullable();
            $table->string('message', 255)->nullable();
            $table->text('log')->nullable();
            $table->string('add_ip', 800)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });

        // ru_property_availabilities table
        Schema::create('ru_property_availabilities', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('ru_property_id', 100);
            $table->integer('property_id')->nullable();
            $table->date('availability_date')->nullable();
            $table->enum('is_available', ['yes', 'no'])->default('yes');
            $table->string('type', 100)->default('standalone');
            $table->tinyInteger('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
            $table->text('reason')->nullable();
            $table->index(['ru_property_id', 'availability_date', 'is_available']);
        });

        // ru_property_blocked table
        Schema::create('ru_property_blocked', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('ru_property_id');
            $table->integer('property_id');
            $table->date('date_from');
            $table->enum('is_available', ['yes', 'no'])->nullable();
            $table->date('date_to');
            $table->string('type', 255);
            $table->timestamps();
            $table->string('reason', 255)->nullable();
            $table->index(['date_from', 'type']);
        });

        // ru_property_minstay table
        Schema::create('ru_property_minstay', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('ru_property_id')->nullable();
            $table->integer('home_id')->nullable();
            $table->date('minstay_date')->nullable();
            $table->integer('is_minstay_count');
            $table->string('type', 100)->default('standalone');
            $table->integer('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
            $table->index(['home_id', 'minstay_date']);
        });

        // ru_property_prices table
        Schema::create('ru_property_prices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('ru_property_id');
            $table->integer('property_id')->nullable();
            $table->integer('price')->nullable();
            $table->string('extra_price', 255)->nullable();
            $table->date('price_date');
            $table->string('type', 100)->default('standalone');
            $table->tinyInteger('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
            $table->index(['property_id', 'price_date', 'ru_property_id']);
        });

        // sidebars table
        Schema::create('sidebars', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 100)->nullable();
            $table->string('slug', 255)->nullable();
            $table->integer('is_checked')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });

        // states table
        Schema::create('states', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('state_name', 255);
            $table->tinyInteger('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });

        // sub_sidebars table
        Schema::create('sub_sidebars', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('sidebar_id');
            $table->string('name', 255);
            $table->string('slug', 255);
            $table->integer('is_checked')->default(1);
            $table->tinyInteger('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });

        // tbl_about_information table
        Schema::create('tbl_about_information', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('about_id');
            $table->string('image', 255);
            $table->string('title', 255);
            $table->text('text');
            $table->tinyInteger('status')->default(1);
            $table->string('add_ip', 20);
            $table->string('add_by', 50);
            $table->string('update_ip', 20)->nullable();
            $table->string('update_by', 50)->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
        });

        // tbl_about_us table
        Schema::create('tbl_about_us', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('banner', 200);
            $table->string('banner_text', 255)->nullable();
            $table->longText('about_content')->nullable();
            $table->longText('service_content')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->string('add_ip', 20);
            $table->string('add_by', 50);
            $table->string('update_ip', 20)->nullable();
            $table->string('update_by', 50)->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
        });

        // tbl_amenities table
        Schema::create('tbl_amenities', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('amenities_name', 200);
            $table->string('amenities_image', 250)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->integer('position')->default(0);
            $table->string('add_ip', 50)->nullable();
            $table->string('add_by', 255)->nullable();
            $table->string('update_ip', 50)->nullable();
            $table->string('update_by', 255)->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
        });

        // tbl_blogs table
        Schema::create('tbl_blogs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('image', 255);
            $table->string('title', 255);
            $table->string('slug', 255);
            $table->text('description');
            $table->string('date', 255);
            $table->string('facebook_url', 255)->nullable();
            $table->string('linkedin_url', 255)->nullable();
            $table->tinyInteger('position')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->string('add_ip', 20);
            $table->string('add_by', 50);
            $table->string('update_ip', 20)->nullable();
            $table->string('update_by', 50)->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
        });

        // tbl_companies table
        Schema::create('tbl_companies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('company_name', 500);
            $table->string('company_address', 1000);
            $table->integer('state_id');
            $table->string('state_name', 100);
            $table->integer('state_code');
            $table->string('gst_no', 20)->nullable();
            $table->string('cin_no', 30)->nullable();
            $table->string('company_phone', 500)->nullable();
            $table->string('company_email', 500)->nullable();
            $table->string('company_website', 500)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->string('add_ip', 30)->nullable();
            $table->string('add_by', 100)->nullable();
            $table->string('update_ip', 30)->nullable();
            $table->string('update_by', 100)->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
        });

        // tbl_faqs table
        Schema::create('tbl_faqs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('question', 255);
            $table->integer('faq_category_id')->default(0);
            $table->text('answer');
            $table->integer('position')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->string('add_ip', 20);
            $table->string('add_by', 50);
            $table->string('update_ip', 20)->nullable();
            $table->string('update_by', 50)->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
        });

        // tbl_faq_categories table
        Schema::create('tbl_faq_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title', 255)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
        });

        // tbl_features table
        Schema::create('tbl_features', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('home_id');
            $table->string('title', 100)->nullable();
            $table->text('detail');
            $table->integer('position')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->string('add_ip', 20);
            $table->string('add_by', 50);
            $table->string('update_ip', 20)->nullable();
            $table->string('update_by', 50)->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
            $table->enum('pType', ['standalone', 'unit', 'multiunit'])->nullable();
            $table->integer('unit_id')->nullable();
            $table->integer('multi_unit_id')->nullable();
        });

        // tbl_gsts table
        Schema::create('tbl_gsts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('slabs_start')->default(1);
            $table->integer('slabs_upto');
            $table->decimal('gst_percentage', 8, 2);
            $table->tinyInteger('status')->default(1);
            $table->integer('position')->default(0);
            $table->string('add_ip', 50)->nullable();
            $table->string('add_by', 255)->nullable();
            $table->string('update_ip', 50)->nullable();
            $table->string('update_by', 255)->nullable();
            $table->timestamps();
        });

        // tbl_homes table
        Schema::create('tbl_homes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('user_id')->nullable();
            $table->integer('parent_user_id')->nullable();
            $table->string('home_name', 100);
            $table->string('slug', 255)->nullable();
            $table->string('features_heading', 100)->nullable();
            $table->integer('home_type_id')->nullable();
            $table->string('home_type', 100)->nullable();
            $table->integer('state_id');
            $table->string('state', 100);
            $table->integer('location_id');
            $table->string('location', 255);
            $table->text('short_description')->nullable();
            $table->text('description')->nullable();
            $table->text('short_direction')->nullable();
            $table->text('direction_how_to_get_there')->nullable();
            $table->text('house_rules')->nullable();
            $table->text('cancellation_policy')->nullable();
            $table->text('things_to_know')->nullable();
            $table->integer('max_number_of_nights')->nullable();
            $table->integer('booking_window')->nullable();
            $table->string('checkin_time', 10)->nullable();
            $table->string('checkout_time', 10)->nullable();
            $table->integer('maximum_number_of_guests')->nullable();
            $table->integer('guests_included')->nullable();
            $table->decimal('extra_guest_charges', 8, 2)->nullable();
            $table->integer('no_of_staff')->nullable();
            $table->integer('no_of_bedrooms')->default(0);
            $table->integer('no_of_bathrooms')->default(0);
            $table->string('map_latitude', 50)->nullable();
            $table->string('map_longitude', 50)->nullable();
            $table->string('map_text', 1000)->nullable();
            $table->string('googlelocation_url', 250)->nullable();
            $table->boolean('pet_friendly')->default(0);
            $table->boolean('stags_allowed')->default(0);
            $table->boolean('private_pool')->default(0);
            $table->decimal('weekly_discounts', 8, 2)->nullable();
            $table->decimal('monthly_discounts', 8, 2)->nullable();
            $table->string('owner_name', 150)->nullable();
            $table->string('owner_email', 150)->nullable();
            $table->string('owner_alternate_email', 150)->nullable();
            $table->string('owner_mobile', 50)->nullable();
            $table->string('owner_pan', 100)->nullable();
            $table->string('owner_company_name', 150)->nullable();
            $table->string('owner_gst_number', 50)->nullable();
            $table->string('owner_country', 100)->nullable();
            $table->string('owner_state', 100)->nullable();
            $table->string('owner_city', 100)->nullable();
            $table->string('owner_address', 120)->nullable();
            $table->string('tourism_license_number', 50)->nullable();
            $table->date('license_expiry_date')->nullable();
            $table->decimal('owner_share', 8, 2)->nullable();
            $table->boolean('status')->default(1);
            $table->integer('position')->default(0);
            $table->string('add_ip', 50)->nullable();
            $table->string('add_by', 255)->nullable();
            $table->string('update_ip', 50)->nullable();
            $table->string('update_by', 255)->nullable();
            $table->string('url_key', 260)->nullable();
            $table->string('meta_title', 200)->nullable();
            $table->string('meta_keyword', 550)->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->integer('ru_property_id')->nullable();
            $table->string('ru_response_id', 200)->nullable();
            $table->text('comms')->nullable();
            $table->string('ru_response_message', 200)->nullable();
            $table->decimal('pl_price', 8, 2)->nullable();
            $table->string('pricelab_response_message', 250)->nullable();
            $table->text('additional_charges')->nullable();
            $table->enum('available_for_rent', ['Yes', 'No'])->default('Yes');
            $table->integer('contact_number')->nullable();
            $table->float('per_night_price', 10, 2)->default(0.00);
            $table->string('address', 500)->nullable();
            $table->string('postal_code', 30)->nullable();
            $table->string('type', 30)->nullable();
            $table->integer('min_no_of_nights')->default(1);
            $table->integer('is_published')->default(0);
            $table->integer('min_stay')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
            $table->text('ru_description')->nullable();
            $table->integer('allow_building')->default(0);
            $table->string('ru_building_id', 100)->nullable();
            $table->index(['location_id', 'status']);
        });

        // tbl_home_amenities table
        Schema::create('tbl_home_amenities', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('home_id')->nullable();
            $table->integer('amenities_id');
            $table->string('amenities_name', 255)->nullable();
            $table->integer('amenities_number')->nullable();
            $table->integer('position')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->string('add_ip', 20);
            $table->string('add_by', 50);
            $table->string('update_ip', 20)->nullable();
            $table->string('update_by', 50)->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
            $table->enum('pType', ['standalone', 'unit', 'multiunit'])->default('standalone');
            $table->integer('unit_id')->nullable();
            $table->integer('multi_unit_id')->nullable();
        });

        // tbl_home_banners table
        Schema::create('tbl_home_banners', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('image', 255);
            $table->string('heading', 255);
            $table->string('subtitle', 255);
            $table->integer('position')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->string('add_ip', 20);
            $table->string('add_by', 50);
            $table->string('update_ip', 20)->nullable();
            $table->string('update_by', 50)->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
        });

        // tbl_home_image_video table
        Schema::create('tbl_home_image_video', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('home_id')->nullable();
            $table->string('type', 255)->default('image');
            $table->string('title', 255)->nullable();
            $table->string('filename', 255);
            $table->tinyInteger('default')->default(0);
            $table->integer('position')->default(0);
            $table->boolean('status')->default(1);
            $table->string('add_ip', 20);
            $table->string('add_by', 50);
            $table->string('update_ip', 20)->nullable();
            $table->string('update_by', 50)->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
            $table->integer('tbl_ru_image_type_id')->nullable();
            $table->enum('pType', ['standalone', 'unit', 'multiunit'])->default('standalone');
            $table->integer('unit_id')->nullable();
            $table->integer('multi_unit_id')->nullable();
            $table->longText('base64_image')->nullable();
        });

        // tbl_home_multi_units table
        Schema::create('tbl_home_multi_units', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('user_id')->nullable();
            $table->integer('parent_user_id')->nullable();
            $table->integer('home_id')->nullable();
            $table->string('unit_name', 100);
            $table->string('unit_name_website', 255)->nullable();
            $table->integer('show_on_home')->default(0);
            $table->decimal('per_night_price', 10, 2)->nullable();
            $table->string('slug', 255)->nullable();
            $table->string('features_heading', 100)->nullable();
            $table->integer('home_type_id');
            $table->string('home_type', 100);
            $table->integer('state_id');
            $table->string('state', 100);
            $table->integer('location_id');
            $table->string('location', 255);
            $table->text('short_description')->nullable();
            $table->text('description')->nullable();
            $table->text('short_direction')->nullable();
            $table->text('direction_how_to_get_there')->nullable();
            $table->text('house_rules')->nullable();
            $table->text('cancellation_policy')->nullable();
            $table->text('website_house_rule')->nullable();
            $table->text('things_to_know')->nullable();
            $table->integer('max_number_of_nights')->nullable();
            $table->integer('booking_window')->nullable();
            $table->string('checkin_time', 10)->nullable();
            $table->string('checkout_time', 10)->nullable();
            $table->integer('maximum_number_of_guests')->nullable();
            $table->integer('guests_included')->nullable();
            $table->decimal('extra_guest_charges', 8, 2)->nullable();
            $table->integer('no_of_staff')->nullable();
            $table->integer('no_of_bedrooms')->default(0);
            $table->integer('no_of_bathrooms')->default(0);
            $table->string('map_latitude', 50)->nullable();
            $table->string('map_longitude', 50)->nullable();
            $table->string('map_text', 1000)->nullable();
            $table->string('googlelocation_url', 250)->nullable();
            $table->boolean('pet_friendly')->default(0);
            $table->boolean('stags_allowed')->default(0);
            $table->boolean('private_pool')->default(0);
            $table->decimal('weekly_discounts', 8, 2)->nullable();
            $table->decimal('monthly_discounts', 8, 2)->nullable();
            $table->string('owner_name', 150)->nullable();
            $table->string('owner_email', 150)->nullable();
            $table->string('owner_alternate_email', 150)->nullable();
            $table->string('owner_mobile', 50)->nullable();
            $table->string('owner_pan', 100)->nullable();
            $table->string('owner_company_name', 150)->nullable();
            $table->string('owner_gst_number', 50)->nullable();
            $table->string('owner_country', 100)->nullable();
            $table->string('owner_state', 100)->nullable();
            $table->string('owner_city', 100)->nullable();
            $table->string('owner_address', 120)->nullable();
            $table->string('tourism_license_number', 50)->nullable();
            $table->date('license_expiry_date')->nullable();
            $table->decimal('owner_share', 8, 2)->nullable();
            $table->boolean('status')->default(1);
            $table->integer('position')->default(0);
            $table->string('add_ip', 50)->nullable();
            $table->string('add_by', 255)->nullable();
            $table->string('update_ip', 50)->nullable();
            $table->string('update_by', 255)->nullable();
            $table->string('url_key', 260)->nullable();
            $table->string('meta_title', 200)->nullable();
            $table->string('meta_keyword', 550)->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->integer('ru_property_id')->nullable();
            $table->string('ru_response_id', 200)->nullable();
            $table->text('comms')->nullable();
            $table->string('ru_response_message', 200)->nullable();
            $table->decimal('pl_price', 8, 2)->nullable();
            $table->string('pricelab_response_message', 250)->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
            $table->text('additional_charges')->nullable();
            $table->enum('available_for_rent', ['Yes', 'No'])->default('Yes');
            $table->integer('contact_number')->nullable();
            $table->string('address', 500)->nullable();
            $table->string('postal_code', 30)->nullable();
            $table->text('ru_description')->nullable();
            $table->integer('min_stay')->default(1);
            $table->integer('is_published')->default(0);
            $table->index(['user_id']);
            $table->index(['location_id']);
            $table->index(['is_published', 'status']);
        });

        // tbl_home_reviews table
        Schema::create('tbl_home_reviews', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('home_id')->nullable();
            $table->integer('unit_id')->default(0);
            $table->integer('multi_unit_id')->default(0);
            $table->string('pType', 255)->nullable();
            $table->string('file', 255)->nullable();
            $table->string('file_type', 255)->nullable();
            $table->string('guest_name', 255);
            $table->date('review_date');
            $table->decimal('rating', 8, 2)->nullable();
            $table->text('comment');
            $table->integer('position')->default(0);
            $table->tinyInteger('display_on_home_page')->default(0);
            $table->string('img', 500)->nullable();
            $table->tinyInteger('status')->default(1);
            $table->string('add_ip', 20);
            $table->string('add_by', 50);
            $table->string('update_ip', 20)->nullable();
            $table->string('update_by', 50)->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
        });

        // tbl_home_types table
        Schema::create('tbl_home_types', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('ru_property_type_id')->nullable();
            $table->integer('ru_ota_code')->nullable();
            $table->string('name', 255);
            $table->tinyInteger('status')->default(1);
            $table->timestamp('deleted_at')->nullable();
            $table->integer('position')->default(0);
            $table->string('add_ip', 50)->nullable();
            $table->string('add_by', 255)->nullable();
            $table->string('update_ip', 50)->nullable();
            $table->string('update_by', 255)->nullable();
            $table->string('url_key', 260)->nullable();
            $table->string('meta_title', 100)->nullable();
            $table->string('meta_keyword', 350)->nullable();
            $table->string('meta_description', 350)->nullable();
            $table->timestamps();
        });

        // tbl_home_units table
        Schema::create('tbl_home_units', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('user_id')->nullable();
            $table->integer('parent_user_id')->nullable();
            $table->integer('home_id')->nullable();
            $table->integer('ru_property_id')->nullable();
            $table->string('unit_name', 100);
            $table->string('unit_name_website', 255)->nullable();
            $table->integer('show_on_home')->default(0);
            $table->decimal('per_night_price', 10, 2)->nullable();
            $table->string('slug', 255)->nullable();
            $table->string('features_heading', 100)->nullable();
            $table->integer('home_type_id');
            $table->string('home_type', 100);
            $table->integer('state_id');
            $table->string('state', 100);
            $table->integer('location_id');
            $table->string('location', 255);
            $table->text('short_description')->nullable();
            $table->text('description')->nullable();
            $table->text('short_direction')->nullable();
            $table->text('direction_how_to_get_there')->nullable();
            $table->text('house_rules')->nullable();
            $table->text('cancellation_policy')->nullable();
            $table->text('website_house_rule')->nullable();
            $table->text('things_to_know')->nullable();
            $table->integer('max_number_of_nights')->nullable();
            $table->integer('booking_window')->nullable();
            $table->string('checkin_time', 10)->nullable();
            $table->string('checkout_time', 10)->nullable();
            $table->integer('maximum_number_of_guests')->nullable();
            $table->integer('guests_included')->nullable();
            $table->decimal('extra_guest_charges', 8, 2)->nullable();
            $table->integer('no_of_staff')->nullable();
            $table->integer('no_of_bedrooms')->default(0);
            $table->integer('no_of_bathrooms')->default(0);
            $table->string('map_latitude', 50)->nullable();
            $table->string('map_longitude', 50)->nullable();
            $table->string('map_text', 1000)->nullable();
            $table->string('googlelocation_url', 250)->nullable();
            $table->boolean('pet_friendly')->default(0);
            $table->boolean('stags_allowed')->default(0);
            $table->boolean('private_pool')->default(0);
            $table->decimal('weekly_discounts', 8, 2)->nullable();
            $table->decimal('monthly_discounts', 8, 2)->nullable();
            $table->string('owner_name', 150)->nullable();
            $table->string('owner_email', 150)->nullable();
            $table->string('owner_alternate_email', 150)->nullable();
            $table->string('owner_mobile', 50)->nullable();
            $table->string('owner_pan', 100)->nullable();
            $table->string('owner_company_name', 150)->nullable();
            $table->string('owner_gst_number', 50)->nullable();
            $table->string('owner_country', 100)->nullable();
            $table->string('owner_state', 100)->nullable();
            $table->string('owner_city', 100)->nullable();
            $table->string('owner_address', 120)->nullable();
            $table->string('tourism_license_number', 50)->nullable();
            $table->date('license_expiry_date')->nullable();
            $table->decimal('owner_share', 8, 2)->nullable();
            $table->boolean('status')->default(1);
            $table->integer('position')->default(0);
            $table->string('add_ip', 50)->nullable();
            $table->string('add_by', 255)->nullable();
            $table->string('update_ip', 50)->nullable();
            $table->string('update_by', 255)->nullable();
            $table->string('url_key', 260)->nullable();
            $table->string('meta_title', 200)->nullable();
            $table->string('meta_keyword', 550)->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->string('ru_response_id', 200)->nullable();
            $table->text('comms')->nullable();
            $table->string('ru_response_message', 200)->nullable();
            $table->decimal('pl_price', 8, 2)->nullable();
            $table->string('pricelab_response_message', 250)->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
            $table->text('additional_charges')->nullable();
            $table->enum('available_for_rent', ['Yes', 'No'])->default('Yes');
            $table->integer('contact_number')->nullable();
            $table->string('address', 500)->nullable();
            $table->string('postal_code', 30)->nullable();
            $table->text('ru_description')->nullable();
            $table->integer('min_stay')->default(1);
            $table->integer('is_published')->default(0);
            $table->integer('allow_building')->default(0);
            $table->integer('no_of_rooms')->nullable();
            $table->string('ru_building_id', 100)->nullable();
            $table->index(['user_id']);
            $table->index(['location_id']);
            $table->index(['is_published', 'status']);
        });

        // tbl_join_our_network_faqs table
        Schema::create('tbl_join_our_network_faqs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('question', 255);
            $table->text('answer');
            $table->integer('position')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->string('add_ip', 20);
            $table->string('add_by', 50);
            $table->string('update_ip', 20)->nullable();
            $table->string('update_by', 50)->nullable();
            $table->timestamps();
            $table->timestamp('deleted_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_join_our_network_faqs');
        Schema::dropIfExists('tbl_home_units');
        Schema::dropIfExists('tbl_home_types');
        Schema::dropIfExists('tbl_home_reviews');
        Schema::dropIfExists('tbl_home_multi_units');
        Schema::dropIfExists('tbl_home_image_video');
        Schema::dropIfExists('tbl_home_banners');
        Schema::dropIfExists('tbl_home_amenities');
        Schema::dropIfExists('tbl_homes');
        Schema::dropIfExists('tbl_gsts');
        Schema::dropIfExists('tbl_features');
        Schema::dropIfExists('tbl_faq_categories');
        Schema::dropIfExists('tbl_faqs');
        Schema::dropIfExists('tbl_companies');
        Schema::dropIfExists('tbl_blogs');
        Schema::dropIfExists('tbl_amenities');
        Schema::dropIfExists('tbl_about_us');
        Schema::dropIfExists('tbl_about_information');
        Schema::dropIfExists('sub_sidebars');
        Schema::dropIfExists('states');
        Schema::dropIfExists('sidebars');
        Schema::dropIfExists('ru_property_prices');
        Schema::dropIfExists('ru_property_minstay');
        Schema::dropIfExists('ru_property_blocked');
        Schema::dropIfExists('ru_property_availabilities');
        Schema::dropIfExists('ru_logs');
        Schema::dropIfExists('ru_locations');
        Schema::dropIfExists('ru_composition_room_ammenities');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('property_booking_payment_requests');
        Schema::dropIfExists('property_bookings');

        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('migrations');
        Schema::dropIfExists('home_owner_details');
        Schema::dropIfExists('home_additional_charges');
        Schema::dropIfExists('failed_jobs');
        Schema::dropIfExists('discount_coupon_code_mappings');
        Schema::dropIfExists('discount_coupons');
        Schema::dropIfExists('cities');
        Schema::dropIfExists('cancellation_slabs');
        Schema::dropIfExists('booking_quotation_properties');
        Schema::dropIfExists('booking_quotations');
        Schema::dropIfExists('booking_guest_ids');
        Schema::dropIfExists('booking_enquiries');
        Schema::dropIfExists('admins');
    }
};
