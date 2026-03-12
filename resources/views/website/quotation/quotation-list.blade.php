
@extends('website.layouts.app')
@section('content')
<style>
    .strike {
        position: relative;
        display: inline-block;
    }
    .strike:after {
        position: absolute;
        content: '';
        width: 100%;
        height: 1px;
        background: #ff0000;
        top: 50%;
        left: 0px;
    }
</style>

<section class="section property-section">
    <div class="container-fluid">
        <div class="section-heading">
            <div class="row gy-3">
                <div class="col-12 col-sm text-center">
                    <h2>Quotation</h2>
                </div>
            </div>
        </div>
        <div class="properties-wrapper">
            <div class="row g-4">
                @if(!empty($quotationProperty) && $quotationProperty->count() > 0)
                    @foreach($quotationProperty as $property)
                        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                            <a href="{{ route('quotation-property-detail', ['ptype' => $property->property_details->ptype, 'slug' => base64_encode($property->id)]) }}" target="_blank" class="card card-properties">
                                <div class="card-img-top">
                                    <div class="swiper-outer">
                                        <div class="swiper swiper-property-image">
                                            <div class="swiper-wrapper">
                                                 @if ($property->property_details->imagesWebsite->where('type', 'image')->isNotEmpty())
                                                     @foreach ($property->property_details->imagesWebsite->where('type', 'image') as $image)

                                                        <div class="swiper-slide">
                                                            <div class="imgBox">
                                                                <img loading="lazy" src="{{ asset($image->website_image) }}" alt="{{ $property->property_details->unit_name_website ?? 'Property Image' }}">
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="swiper-slide">
                                                        <div class="imgBox">
                                                            <img loading="lazy" src="{{ asset('assets/images/noimage-property.jpg') }}" alt="No Image Available">
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="swiper-button-prev"></div>
                                            <div class="swiper-button-next"></div>
                                            <div class="swiper-pagination"></div>
                                        </div>
                                    </div>
                                    
                                    <div class="rating">
                                        {{ $property->property_details->rating ?? '4.8' }} <i class="icon-star text-primary"></i>
                                    </div>
                                    <div class="overlayInfo">
                                        Upto {{ $property->property_details->maximum_number_of_guests == 1 ? $property->property_details->maximum_number_of_guests . ' Guest' : $property->property_details->maximum_number_of_guests . ' Guests' }} + {{ $property->property_details->no_of_bedrooms == 1 ? $property->property_details->no_of_bedrooms . ' Room' : $property->property_details->no_of_bedrooms . ' Rooms' }} + {{ $property->property_details->no_of_bathrooms ?? '8' }} Baths
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="card-title h4 mb-0">{{ $property->property_name ?? '' }}</div>
                                        <div class="card-text">{{ $property->property_details->locationData->location_name ?? 'Lonavala' }}, {{ $property->property_details->state ?? '' }}</div>
                                        <div class="price">
                                            @if($property->payable_amount > 0)
                                                @if(round($property->discounted_per_night_price) < round($property->current_per_night_price))
                                                    <span class="strike">₹{{ number_format($property->current_per_night_price) }}</span>
                                                @endif
                                                from ₹{{ number_format($property->discounted_per_night_price) }}
                                            @else
                                                @if(round($property->discounted_per_night_price) < round($property->current_per_night_price))
                                                    <span class="strike">₹{{ number_format($property->current_per_night_price) }}</span>
                                                @endif
                                                from ₹0
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                @else
                    <div class="col-12 text-center">
                        <p>No properties available at the moment.</p>
                    </div>
                @endif
            </div>
            {{-- <div class="row">
                <div class="col-12 text-center pt-4">
                    <a href="#/" class="btn btn-plus"><div class="icon"><span class="icon-plus"></span></div> View all properties</a>
                </div>
            </div> --}}
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        var properties = document.querySelectorAll('.swiper-property-image');
        properties.forEach((property) => {
            new Swiper(property, {
                slidesPerView: 1,
                effect: "fade",
                fadeEffect: {
                    crossFade: true
                },
                pagination: {
                    el: ".swiper-pagination",
                    clickable: true,
                },
                navigation: {
                    nextEl: ".swiper-button-next",
                    prevEl: ".swiper-button-prev",
                },
            });
        });
    });
</script>
@endsection