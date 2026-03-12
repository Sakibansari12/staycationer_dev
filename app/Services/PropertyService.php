<?php

namespace App\Services;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\PropertyBooking;
use App\Models\PropertyBookingPaymentRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use App\Models\TblHomeUnit;
use App\Models\TblHomeMultiUnit;
use App\Models\RuPropertyPrice;
use App\Models\RuPropertyAvailability;
use App\Http\Controllers\MinStayController;
use App\Models\RuMinStay;
use App\helper\MasterHelper;
use App\helper\TblLocation;
use Razorpay\Api\Api;
use Config;
use Mail;
use DB;
use URL;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class PropertyService{
    public function __construct(){
       
    }
   
    
    public function filterPropertyListByDates($requestParams = []){
        $requestParams = (object)$requestParams;
        try {
            //----------------merge properties----------------//
            // $units = TblHomeUnit::whereNotNull('ru_property_id')->get();
            // $multiUnits = TblHomeMultiUnit::whereNotNull('ru_property_id')->get();
            // $properties =  $units->merge($multiUnits);


        $units = $this->applyUserRoleFilter(
            TblHomeUnit::whereNotNull('ru_property_id')->where('status', 1)->where('only_for_enquiry', 0)->where('ru_status', 1)
        )->get();
        
        $multiUnits = $this->applyUserRoleFilter(
            TblHomeMultiUnit::whereNotNull('ru_property_id')->where('status', 1)->where('only_for_enquiry', 0)->where('ru_status', 1)
        )->get();
        
        $properties = $units->merge($multiUnits);


            // $user = Auth::guard('admin')->user();
       
            // $properties = $properties->filter(function ($property) use ($user) {
            //     if (in_array($user->role_id, [3, 4, 5])) {
            //         return $property->parent_user_id == $user->parent_user_id;
            //     } elseif ($user->role_id == 6) {
            //         return $property->user_id == $user->id;
            //     } elseif ($user->role_id == 7) {
            //         return $property->parent_user_id == $user->id;
            //     }
            //     return true;
            // })->values(); 



            //--------------Website markup------------//

            $markup = setting()->website_markup ?? 0;
            //-------------------filter by checkin and checkout date-------------//
            if(!empty($requestParams->checkin_date) && !empty($requestParams->checkout_date)){
                $checkInDate = date('Y-m-d', strtotime($requestParams->checkin_date));
                $checkOutDate = date('Y-m-d', strtotime($requestParams->checkout_date));
                
               // $checkInDate = $requestParams->checkin_date ? Carbon::createFromFormat('d/m/Y', $requestParams->checkin_date)->format('Y-m-d') : null;
               // $checkOutDate = $requestParams->checkout_date ? Carbon::createFromFormat('d/m/Y', $requestParams->checkout_date)->format('Y-m-d') : null;
        
                
                $last_date =  date('Y-m-d', strtotime($checkOutDate. '-1 days'));
                if($last_date ==$checkInDate){
                    $date_difference_count = 1;
                }
                else{
                    $date_difference_count = MasterHelper::getDateDifference($checkInDate, $checkOutDate);
                }
                $date_difference_count = (integer)$date_difference_count;
                
                //--------------filter property by minstay--------------------//
                // $filteredProperties = $properties->filter(function ($property) use ($checkInDate, $checkOutDate, $date_difference_count) {
                //     $minStayController = new MinStayController();
                //     $minStays = $minStayController->syncMinStayByRu(date('Y-m-d', strtotime($checkInDate)), $property->ru_property_id);
                //     // Reject property if its minStay is greater than date_difference_count
                //     return (int)$date_difference_count >= (int)$minStays;
                // });


                // $properties = $filteredProperties->values();
            
                //--------------filter property by availability--------------------//
                $filteredProperties = $properties->reject(function ($property) use ($checkInDate, $checkOutDate) {
                    return RuPropertyAvailability::where('ru_property_id', $property->ru_property_id)
                        ->whereBetween('availability_date', [$checkInDate, $checkOutDate])
                        ->where('is_available', 'no')
                        ->exists();
                }); 
                $properties = $filteredProperties->values();
                
                //--------------map price--------------------//
                $properties = $properties->map(function ($property) use ($checkInDate, $checkOutDate, $markup, $last_date, $date_difference_count) {
                    $price = RuPropertyPrice::where('ru_property_id', $property->ru_property_id)->whereBetween('price_date', [$checkInDate,$last_date])->sum('price');
                    $per_night_price = round($price/$date_difference_count);
                    $property->website_markup_price  = ($per_night_price*$markup)/100;
                    $per_night_price = $per_night_price +  ($per_night_price*$markup)/100;
                    $property->per_night_price = $per_night_price;
                    $property->no_of_nights = $date_difference_count;
                    $property->price = $per_night_price*$date_difference_count;
                    $property->date_from = $checkInDate;
                    $property->date_to = $checkOutDate;
                    return $property; 
                })->values();  
            }
            return $properties;
        }
        catch (Exception $e) {
           return $e;
        }
    }

    public static function applyUserRoleFilter(Builder $query): Builder
    {
        // 1 super admin, 2 admin, 3 finance, 4 front office, 
        //5 reservation, 6 owners, 7 property manager

        $user = Auth::guard('admin')->user();
        if($user->role_id != 1){
            if (in_array($user->role_id, [3,4,5,2])) {
                $query->where('parent_user_id', $user->parent_user_id);
            } elseif ($user->role_id == 6) {
                $query->where('owner_id', $user->id);
            } elseif ($user->role_id == 7) {
                $query->where('parent_user_id', $user->id);
            }
        }

        return $query;

        

        // return $query;
    }
    
    public static function applyUserOwenerExRoleFilter(Builder $query): Builder
    {
        $user = Auth::guard('admin')->user();
        if($user->role_id != 1){
            if (in_array($user->role_id, [3,4,5,2])) {
                $query->where('parent_user_id', $user->parent_user_id);
            } elseif ($user->role_id == 6) {
                $query->where('parent_user_id', $user->id);
            } elseif ($user->role_id == 7) {
                $query->where('parent_user_id', $user->id);
            }
        }
        return $query;
    }
    
    public function websitePropertyListByDates($requestParams = []){
        $requestParams = (object)$requestParams;
        try {
            //----------------merge properties----------------//
            $units = TblHomeUnit::with(['imagesWebsite', 'websiteAmenities', 'homeReviews', 'locationData'])->where('status', 1)->where('ru_status', 1)->whereNotNull('ru_property_id')->get()->map(function ($unit) {
                $unit->pType = 'unit';
                return $unit;
            });
            $multiUnits = TblHomeMultiUnit::with(['imagesWebsite', 'websiteAmenities', 'homeReviews', 'locationData'])->where('ru_status', 1)->where('status', 1)->whereNotNull('ru_property_id')->get()->map(function ($multiUnit) {
                $multiUnit->pType = 'multiunit';
                return $multiUnit;
            });
            $properties =  $units->concat($multiUnits);
            //--------------Website markup------------//
            $markup = setting()->website_markup ?? 0;
            //-------------------filter by checkin and checkout date-------------//
            if(!empty($requestParams->checkin_date) && !empty($requestParams->checkout_date)){
                $checkInDate = date('Y-m-d', strtotime($requestParams->checkin_date));
                $checkOutDate = date('Y-m-d', strtotime($requestParams->checkout_date));
                $last_date =  date('Y-m-d', strtotime($checkOutDate. '-1 days'));
                if($last_date ==$checkInDate){
                    $date_difference_count = 1;
                }
                else{
                    $date_difference_count = MasterHelper::getDateDifference($checkInDate, $checkOutDate);
                }
                $date_difference_count = (integer)$date_difference_count;
                
                //--------------filter property by minstay--------------------//
                $filteredProperties = $properties->filter(function ($property) use ($checkInDate, $checkOutDate, $date_difference_count) {
                    $minStayController = new MinStayController();
                    $minStays = $minStayController->syncMinStayByRu(date('Y-m-d', strtotime($checkInDate)), $property->ru_property_id);
                    // Reject property if its minStay is greater than date_difference_count
                    return (int)$date_difference_count >= (int)$minStays;
                });
                $properties = $filteredProperties->values();
            
                //--------------filter property by availability--------------------//
                $filteredProperties = $properties->reject(function ($property) use ($checkInDate, $checkOutDate) {
                    return RuPropertyAvailability::where('ru_property_id', $property->ru_property_id)
                        ->whereBetween('availability_date', [$checkInDate, $checkOutDate])
                        ->where('is_available', 'no')
                        ->exists();
                }); 
                $properties = $filteredProperties->values();
                
                //--------------map price--------------------//
                $properties = $properties->map(function ($property) use ($checkInDate, $checkOutDate, $markup, $last_date, $date_difference_count) {
                    $price = RuPropertyPrice::where('ru_property_id', $property->ru_property_id)->whereBetween('price_date', [$checkInDate,$last_date])->sum('price');
                    $per_night_price = round($price/$date_difference_count);
                    $per_night_price = $per_night_price +  ($per_night_price*$markup)/100;
                    $property->per_night_price = $per_night_price;
                    $property->no_of_nights = $date_difference_count;
                    $property->price = $per_night_price*$date_difference_count;
                    $property->date_from = $checkInDate;
                    $property->date_to = $checkOutDate;
                    
                    $reviews = $property->homeReviews;
                    $rating = 0;
                    if ($reviews && $reviews->count() > 0) {
                        $rating = round($reviews->avg('rating'), 1); 
                    }
                    $property->rating = $rating;
                    
                    return $property; 
                })->values();  
            }
            return $properties;
        }
        catch (Exception $e) {
           return $e;
        }
    }

    public function list($requestParams = []){
        try {
            $units = TblHomeUnit::with(['imagesWebsite', 'websiteAmenities', 'homeReviews', 'locationData'])->where('ru_status', 1)->where('status', 1)->whereNotNull('ru_property_id')->get()->map(function ($unit) {
                $unit->pType = 'unit';
                return $unit;
            });
            $multiUnits = TblHomeMultiUnit::with(['imagesWebsite', 'websiteAmenities', 'homeReviews', 'locationData'])->where('ru_status', 1)->where('status', 1)->whereNotNull('ru_property_id')->get()->map(function ($multiUnit) {
                $multiUnit->pType = 'multiunit';
                return $multiUnit;
            });
            $properties =  $units->concat($multiUnits);
            
            $properties = $properties->shuffle();
            
            //dd($properties);
            $markup = setting()->website_markup ?? 0;
            $properties = $properties->map(function ($property) use ($markup) {
                $avaliability = RuPropertyAvailability::where('ru_property_id', $property->ru_property_id)
                    ->where('availability_date', '>=', date('Y-m-d'))
                    ->where('is_available', 'yes')
                    ->first();
                if($avaliability){    
                    $checkInDate  = $avaliability->availability_date;
                    $minStayController = new MinStayController();
                    $minStay = 1;
                    $minStays = $minStayController->syncMinStay(date('Y-m-d', strtotime($checkInDate)), $property->id, $property->pType);
                    
                    if($minStays){
                        $minStay = (integer)$minStays;
                    }
                    $checkOutDate = date('Y-m-d', strtotime($checkInDate . ' +' . $minStay . ' days'));
                    $last_date =  date('Y-m-d', strtotime($checkOutDate. '-1 days'));
                    if($last_date ==$checkInDate){
                        $date_difference_count = 1;
                    }
                    else{
                        $date_difference_count = MasterHelper::getDateDifference($checkInDate, $checkOutDate);
                    }
                    $price = RuPropertyPrice::where('ru_property_id', $property->ru_property_id)->whereBetween('price_date', [$checkInDate,$last_date])->sum('price');
                    $per_night_price = round($price/$date_difference_count);
                    $per_night_price = $per_night_price +  ($per_night_price*$markup)/100;
                    $property->per_night_price = $per_night_price;
                    $property->no_of_nights = $date_difference_count;
                    $property->price = $per_night_price*$date_difference_count;
                    $property->date_from = $checkInDate;
                    $property->date_to = $checkOutDate;
                    
                    $reviews = $property->homeReviews;
                    $rating = 0;
                    if ($reviews && $reviews->count() > 0) {
                        $rating = round($reviews->avg('rating'), 1); 
                    }
                    $property->rating = $rating;
                    
                    return $property;
                }    
            })->values();
            
            return $properties;
        }
        catch (Exception $e) {
           return $e;
        }
    }
    
    public function getPropertyDetailBySlug(array $requestParams = []) {
      
        $requestParams = (object) $requestParams;
        
        try {
            // Merge properties
            $property = ($requestParams->pType === 'unit')
                ? TblHomeUnit::with(['imagesWebsite', 'home', 'locationData', 'propertyVideo', 'homeReviews', 'websiteamenities'])->where('ru_status', 1)->where('url_key', $requestParams->slug)->first()
                : TblHomeMultiUnit::with(['imagesWebsite', 'home', 'locationData','propertyVideo', 'homeReviews', 'websiteamenities'])->where('ru_status', 1)->where('url_key', $requestParams->slug)->first();
            
            // Website markup
            $markup = setting()->website_markup ?? 0;
            
            if (!$property) {
                return null; // Return null if property not found
            }
    //dd($property);
            // Filter by check-in and check-out date
            if (!empty($requestParams->checkin_date) && !empty($requestParams->checkout_date)) {
                $checkInDate = date('Y-m-d', strtotime($requestParams->checkin_date));
                $checkOutDate = date('Y-m-d', strtotime($requestParams->checkout_date));
                $lastDate = date('Y-m-d', strtotime($checkOutDate . ' -1 days'));
                
                $dateDifferenceCount = ($lastDate === $checkInDate) 
                    ? 1 
                    : MasterHelper::getDateDifference($checkInDate, $checkOutDate);
                
                $dateDifferenceCount = (int) $dateDifferenceCount;
                
                $property->per_night_price = round(
                    RuPropertyPrice::where('ru_property_id', $property->ru_property_id)
                        ->whereBetween('price_date', [$checkInDate, $lastDate])
                        ->sum('price') / $dateDifferenceCount
                );
                
                $property->per_night_price += ($property->per_night_price * $markup) / 100;
                $property->no_of_nights = $dateDifferenceCount;
                $property->price = $property->per_night_price * $dateDifferenceCount;
                $property->date_from = $checkInDate;
                $property->date_to = $checkOutDate;
            }
            else {
                
                $availability = RuPropertyAvailability::where('ru_property_id', $property->ru_property_id)
                    ->where('availability_date', '>=', date('Y-m-d'))
                    ->where('is_available', 'yes')
                    ->first(); 
                
                if ($availability) {
                    $checkInDate = $availability->availability_date;
                    $minStay = 1;
                    $minStayController = new MinStayController();
                    $minStays = $minStayController->syncMinStay(date('Y-m-d', strtotime($checkInDate)), $property->id, $property->pType);
                    
                    $minStayDetail = RuMinStay::where(['ru_property_id'=>$property->ru_property_id, 'minstay_date'=>date('Y-m-d', strtotime($checkInDate)), 'type'=>$property->pType])->first();
                 
                    if($minStayDetail){
                        $minStay = (integer)$minStayDetail->is_minstay_count;
                    }
                   
                  
                    $checkOutDate = date('Y-m-d', strtotime($checkInDate . ' +' . $minStay . ' days'));
                   
                    $last_date =  date('Y-m-d', strtotime($checkOutDate. '-1 days'));
                    if($last_date ==$checkInDate){
                        $date_difference_count = 1;
                    }
                    else{
                        $date_difference_count = MasterHelper::getDateDifference($checkInDate, $checkOutDate);
                    }
                    $price = RuPropertyPrice::where('ru_property_id', $property->ru_property_id)->whereBetween('price_date', [$checkInDate,$checkOutDate])->sum('price');
                    $property->per_night_price = round($price/$date_difference_count);
                    $property->per_night_price += ($property->per_night_price * $markup) / 100;
                    $property->no_of_nights = $date_difference_count;
                    $property->price = $property->per_night_price * $date_difference_count;
                    $property->date_from = $checkInDate;
                    $property->date_to = $checkOutDate;
                }
            }
            return $property;
        } catch (\Exception $e) {
            //dd($e);
            Log::error('Error fetching property details: ' . $e->getMessage());
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }
    
}