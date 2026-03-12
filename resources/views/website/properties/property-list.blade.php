@extends('website.layouts.app')
@section('content')
 @php
    $locationName = '';
    $locations = getLocations();
    
    
    $searchLocation = request('locationName');
    $selectedLocation = '';
    if (request('type') == 'search') {
          $selectedLocation = $searchLocation;
    }
    
    
    
    $slug = request('locationName');
    if ($slug && isset($locations)) {
        $location = $locations->firstWhere('slug_name', $slug);
        $locationName = $location?->location_name ?? '';
    }
    
    $collectionName = '';
    $collections = getCollections();
    $collection_slug = request('collection');
    if ($collection_slug && isset($collections)) {
        $collection = $collections->firstWhere('slug_name', $collection_slug);
        $collectionName = $collection?->collection_name ?? '';
    }
@endphp  
<div class="inner-page">
    <div class="breadcrum">
        <div class="container-fluid">
            <ul>
                <li><a href="./">Home</a></li>
                @if(request('type') == 'all-property')
                     <li>All Properties</li>
                @else
                <li>Properties in 
                  @if (!request('collection'))
                     {{ $locationName ?? '' }}
                    @endif
                    @if (request('collection'))
                     {{ $collectionName ?? '' }}
                    @endif
                </li>
                @endif
            </ul>
        </div>
    </div>
    <section class="section properties-listing pt-4">
        <div class="container-fluid">
            <div class="section-heading">
                @if(request('type') == 'all-property')
                     <h1>All Properties</h1>
                @else
                <h1>Properties in 
                    @if (!request('collection'))
                     {{ $locationName ?? '' }}
                    @endif
                    @if (request('collection'))
                     {{ $collectionName ?? '' }}
                    @endif
                </h1> 
                @endif
                <div class="total-stays" id="totalStays">
                    {{ $propertyCount ?? '' }} out of {{ $totalStays ?? '' }} {{ $totalStays == 1 ? 'Stay' : 'Stays' }}
                </div> 
            </div>
            <div class="row gx-5">
                @include('website.properties.left-side-filter')

                

                <div class="col-12 col-xl properties-col">
                    <div class="row align-items-center filter-row">
                        <div class="col filter-col">
                            <a href="javascript:void(0)" class="mch-filter"><span class="icon-filter"></span> Filter</a>
                        </div>

<!-- start -->

                <div class="col-auto manageOverflow pe-0 filter-Tabs" id="scrollContainer">
                                        <div class="filter-scroll-container">
                                            <div class="filter-section rounded">
                                                <div class="d-flex flex-nowrap align-items-center gap-3">


                                                    <div class="filter-item flex-shrink-0">
                                                        <select class="form-select filter-select filter-select-rating" aria-label="Rating" id="ratingSortSelect">
                                                            <option value="" selected disabled>Sort by Rating</option>
                                                            <option value="rating_high_to_low">Highest First</option>
                                                            <option value="rating_low_to_high">Lowest First</option>
                                                        </select>
                                                    </div> 
                                                <input type="hidden" id="rating_sort_order" name="rating_sort_order" value="{{ request('rating_sort') }}">

                                                    @php
                                                        $selectedSort = request('sort') ?? 'low_to_high';
                                                    @endphp
                                                    <input type="hidden" id="sort_order" name="sort_order" value="{{ $selectedSort }}">

                                                    <div class="filter-item flex-shrink-0">
                                                        <select class="form-select filter-select filter-select-price" aria-label="Price">
                                                            <option selected disabled>Sort by Price</option>
                                                            <option value="low_to_high">Low to High</option>
                                                            <option value="high_to_low">High to Low</option>
                                                        </select>
                                                    </div>



                                                </div>
                            </div>
                        </div>
                    </div>
<!-- end -->







                        <!-- <div class="col-auto">
                            <div class="fl-group">
                            @php
                                $selectedSort = request('sort') ?? 'low_to_high';
                            @endphp
                            <input type="hidden" id="sort_order" name="sort_order" value="{{ $selectedSort }}">
                            <a class="btn dropdown-toggle px-3" id="sortDropdownBtn" href="javascript:void(0)" data-bs-toggle="dropdown" aria-expanded="true">
                                @if ($selectedSort == 'high_to_low')
                                    Price: High to Low
                                @else
                                    Price: Low to High
                                @endif
                                <span class="icon-chevron-down"></span>
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item sort-option {{ $selectedSort == 'low_to_high' ? 'active' : '' }}" data-sort="low_to_high" href="javascript:void(0)">
                                        Price: Low to High
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item sort-option {{ $selectedSort == 'high_to_low' ? 'active' : '' }}" data-sort="high_to_low" href="javascript:void(0)">
                                        Price: High to Low
                                    </a>
                                </li>
                            </ul>
                            </div>    
                        </div> -->
                    </div>
                        @include('website.properties.ajax-filter-property')
                </div>


            </div>
        </div>
    </section>    
</div>


@if (!request('collection'))
   @if($collection_data->isNotEmpty())
<section class="section section-swiper bg-primary-light property-section">
        <div class="container-fluid">
            <div class="section-heading">
                <div class="row gy-3">
                    <div class="col-12 col-sm text-center">
                        <h2>Curated Collections</h2>
                    </div>                  
                </div>
            </div>
            <div class="properties-wrapper">
                    <div class="swiper-main-outer">
                        <div class="swiper swiper-collection">
                            <div class="swiper-wrapper">
                                @foreach($collection_data as $collection)
                                    <div class="swiper-slide">
                                        <a href="{{ route('property-list', ['collection' => $collection->slug_name]) }}" class="card card-collection">                                        
                                            <div class="imgBox">
                                                @php
                                                  $imagePath = public_path('storage/collection/' . ($collection->image ?? ''));
                                                @endphp
                                                @if(!empty($collection->image) && file_exists($imagePath))
                                                <img loading="lazy" src="{{ asset('storage/collection/' . $collection->image) }}" alt="">
                                                @else
                                                <img src="{{ asset('assets/website/images/no-image.png') }}" alt="">
                                                @endif
                                            </div>
                                            <div class="content">
                                                <h3>{{ $collection->collection_name ?? '' }}</h3>
                                               {!! $collection->collection_description ?? '' !!}
                                            </div>
                                            
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="row gx-3 align-items-center mt-4 pt-3 controls">
                            <div class="col-auto">
                                <div class="pagination">
                                    <div class="swiper-pagination"></div>
                                </div>
                            </div>
                            <div class="col"><div class="line"></div></div>
                            <div class="col-auto position-relative">
                                <button class="btn p-0 swiper-outer-prev"><span class="icon-arrow-left"></span></button>
                            </div>
                            <div class="col-auto position-relative">
                                <button class="btn p-0 swiper-outer-next"><span class="icon-arrow-right"></span></button>
                            </div>
                        </div>                            
                    </div>
            </div>
        </div>
    </section>
    @endif
@endif
<script>
    document.addEventListener('DOMContentLoaded', () => { 
           var swiper = new Swiper(".swiper-collection", {
            spaceBetween: 32,
            grabCursor: true,
            pagination: {
                el: ".property-section .controls .swiper-pagination",
                type: "fraction",
                
                formatFractionCurrent: (n) => (n < 10 ? "0" + n : n),
                formatFractionTotal: (n) => (n < 10 ? "0" + n : n),
            },
            navigation: {
                nextEl: ".property-section .controls .swiper-outer-next",
                prevEl: ".property-section .controls .swiper-outer-prev",
            },
            breakpoints: {
                320: {
                    slidesPerView: 1,
                },
                575: {
                    slidesPerView: 2,
                },
                991: {
                    slidesPerView: 3,
                },
                1700: {
                    spaceBetween: 40,
                    slidesPerView: 3,
                }
            }
        });

        

        new Swiper('.swiper-property-image', {
            spaceBetween: 30,
            pagination: {
                el: ".swiper-property-image .swiper-pagination",
                dynamicBullets: true,
                clickable: true
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev'
            },
            mousewheel: {
                enabled: true, 
                forceToAxis: true                         
            },
        });



        ScrollTrigger.matchMedia({
            "(min-width: 1300px)": function () {
                ScrollTrigger.create({           
                    pin: '.filter-card',
                    start: 'top top+=105px',
                    end: function(){
                        let h = ($(".properties-col").height() - $('.filter-card').height()) - 100;        
                        return `${h}px top`
                    }, 
                    //markers: true,
                });
                $(".nano").nanoScroller({ alwaysVisible: true });
            
            },
            "(max-width: 991px)": function () {
                $(".nano").nanoScroller({ destroy: true });
            }
        })


        $(document).on("click",'.mch-filter', function(){
            $('body').addClass('mch-filter-open');
        })

        $(document).on("click",'.filter-card .close-btn', function(){
            $('body').removeClass('mch-filter-open');
        })


        
    })
</script>
@endsection