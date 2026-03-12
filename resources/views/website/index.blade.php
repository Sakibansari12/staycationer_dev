
@extends('website.layouts.app')
@section('content')
   
    <section class="section flex-wrap section-hero">
    <div class="swiper hero-banner-swiper">
        <div class="swiper-wrapper ">
               @if($banner_data->isNotEmpty())
                        @foreach($banner_data as $banner)
            <div class="swiper-slide">
                <div class="section-bg">
                    <img src="{{ $banner->image ?? '' }}" alt="">
                    <div class="hero_Content">
                        @if($banner->heading)
                        <h1>{!! $banner->heading ?? '' !!}</h1>
                        @endif
                        @if($banner->link && $banner->button_name)
                            <a href="{{ $banner->link ?? '' }}">{{ $banner->button_name ?? '' }}</a>
                        @endif

                    </div>
                </div>
            </div>
              @endforeach
                    @endif
        </div>
        <!-- </div> -->

        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>

    <div class="container hero-content-container position-relative">
        <div class="row">
            <div class="col-12">
                <div class="hero-card text-center">
                    @include('website.search.search')
                </div>
            </div>
        </div>
    </div>
</section>


    <section class="section section-swiper bg-primary-light location-section">
        <div class="container-fluid">
            <div class="section-heading">
                <div class="row gy-3">
                    <div class="col-12 text-center col-sm">
                        <h2>Locations</h2>
                    </div>                  
                </div>
            </div>

            <div class="properties-wrapper">
                <div class="swiper-main-outer">
                    <div class="swiper swiper-location">
                        <div class="swiper-wrapper">
                            @if($location_data->isNotEmpty())
                                @foreach($location_data as $location)
                                <div class="swiper-slide">
                                    <div>
                                        <a href="{{ route('property-list', ['location' => $location->slug_name, 'locationName' => $location->slug_name  ]) }}" class="card card-location">
                                            <div class="imgBox">
                                                @php
                                                $imagePath = public_path('storage/location/' . ($value->image ?? ''));
                                                @endphp
                                                @if(!empty($location->image) && file_exists($imagePath))
                                                <img src="{{ asset('storage/location/' . $location->image) }}" alt="location Image">
                                                @else
                                                <img src="{{ asset('assets/website/images/no-image.png') }}" alt="">
                                                @endif
                                                <h3>{{ $location->location_name }}</h3>
                                            </div> 
                                        </a>
                                    </div>
                                </div>
                                @endforeach
                            @endif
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

    
    
    <section class="section property-section">
        <div class="container-fluid">
            <div class="section-heading">
                <div class="row gy-3">
                    <div class="col-12 col-sm text-center">
                        <h2>Featured Properties</h2>
                    </div>                  
                </div>
            </div>
            <div class="properties-wrapper">
                <div class="row g-4">
                    @if($combinedPropertyData->isNotEmpty())
                    @foreach ($combinedPropertyData as $property)
                    @php $priceAndAvaliability = getPriceAndAvalibility($property->ru_property_id, $property->pType);   @endphp
                        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                            <a href="{{ route('property-detail', ['ptype' => $property->ptype, 'slug' => $property->url_key]) }}" target="_blank" class="card card-properties">
                                <div class="card-img-top">
                                    <div class="swiper-outer">
                                        <div class="swiper swiper-property-image">
                                            <div class="swiper-wrapper">
                                            @if ($property->imagesWebsite->where('type', 'image')->isNotEmpty())
                                                @foreach ($property->imagesWebsite->where('type', 'image') as $image)
                                                <div class="swiper-slide">
                                                    <div class="imgBox">
                                                        <img loading="lazy" src="{{ asset($image->website_image) }}" alt="">
                                                    </div>
                                                </div>
                                            @endforeach
                                            @else
                                                <div class="swiper-slide">
                                                    <div class="imgBox">
                                                            <img loading="lazy" src="{{ asset('assets/website/images/no-image.png') }}"  alt="">
                                                    </div>
                                                </div>
                                            @endif
                                            </div>
                                            <div class="swiper-button-prev"></div>
                                            <div class="swiper-button-next"></div>        
                                            <div class="swiper-pagination"></div>
                                        </div>
                                    </div>
                                   @php
                                            $averageRating = $property->homeReviews->avg('rating');
                                        @endphp

                                        @if ($averageRating)
                                            @php
                                                $roundedRating = floor((float) $averageRating);
                                            @endphp

                                            <div class="rating">
                                                {{ number_format($averageRating, 1) }}
                                                    <i class="icon-star text-primary"></i>
                                            </div>
                                        @endif
                                    <div class="overlayInfo">
                                        Upto {{ $property->maximum_number_of_guests == 1 ? $property->maximum_number_of_guests . ' Guest' : $property->maximum_number_of_guests . ' Guests' }} + {{ $property->no_of_bedrooms == 1 ? $property->no_of_bedrooms . ' Room' : $property->no_of_bedrooms . ' Rooms' }} + {{ $property->no_of_bathrooms == 1 ? $property->no_of_bathrooms . ' Bathroom' : $property->no_of_bathrooms . ' Bathrooms' }}
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="card-title h4 mb-0">{{ $property->unit_name_website ?? '' }}</div>
                                        <div class="card-text">{{ $property->locationData->location_name ?? '' }}, {{ $property->state }}</div>
                                        <div class="price">from &#8377;{{ number_format($priceAndAvaliability['per_night_price']) }} per night</div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    
                    @endforeach
                    @endif

                </div>
                <div class="row">
                    <div class="col-12 text-center pt-4">
                        <a href="{{ route('property-list', ['type' => 'all-property']) }}" class="btn btn-plus"><div class="icon"><span class="icon-plus"></span></div> View all properties</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
                                                    <img src="{{ asset('storage/collection/' . $collection->image) }}" alt="collection Image">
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

    <section class="section section-why">
        <div class="container">
            <div class="section-heading">
                <div class="row gy-3">
                    <div class="col-12 col-sm text-center">
                        <h2>India's Trusted <span class="text-primary">Luxury Stays</span></h2>
                    </div>
                </div>
            </div>

            @foreach ( $services as $service)
            <div class="row align-items-center justify-content-center">
                <div class="col-12 col-lg order-2 order-lg-1">
                    <div class="fl flp position-relative">
                        <div class="whyBorder"></div>
                        <div class="row">
                            <div class="col-12">
                                <div class="iconBox">
                                    <div class="icon">
                                         <img id="propertiesIconPreview"
                                            src="{{ $service->customer_service_icon ? asset('storage/' . $service->customer_service_icon) : '' }}"
                                            alt="Properties Icon" width="100">
                                    </div>
                                    <div class="content">
                                        <h3>{{$service->customer_service_title}}</h3>
                                      {!! $service->customer_service_short_description !!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="iconBox">
                                    <div class="icon">
                                      <img id="propertiesIconPreview"
                                            src="{{ $service->privacy_flexibility_icon ? asset('storage/' . $service->privacy_flexibility_icon) : '' }}"
                                            alt="Properties Icon" width="100">
                                    </div>
                                    <div class="content">
                                        <h3>{{$service->privacy_flexibility_title}}</h3>
                                        {!! $service->privacy_flexibility_short_description !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-auto order-1 order-lg-2">
                    <div class="roundLogo">
                         <img src="{{ asset('storage/' . $service->image) }}" alt="" class="img-fluid">
                    </div>
                </div>
                <div class="col-12 col-lg order-3 order-lg-3">
                    <div class="fr frp position-relative">
                        <div class="whyBorder"></div>
                        <div class="row">
                            <div class="col-12">
                                <div class="iconBox">
                                    <div class="icon">
                                       <img id="propertiesIconPreview"
                                            src="{{ $service->professionally_managed_icon ? asset('storage/' . $service->professionally_managed_icon) : '' }}"
                                            alt="Properties Icon" width="100">
                                    </div>
                                    <div class="content">
                                        <h3>{{$service->professionally_managed_title}}</h3>
                                        {!! $service->professionally_managed_description!!}
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="iconBox">
                                    <div class="icon">
                                       <img id="propertiesIconPreview"
                                            src="{{ $service->best_feature_icon ? asset('storage/' . $service->best_feature_icon) : '' }}"
                                            alt="Properties Icon" width="100">
                                    </div>
                                    <div class="content">
                                        <h3>{{$service->best_feature_title}}</h3>
                                           {!! $service->best_feature_description !!}
                                    
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    
    @if(count($blogs) > 0)
    <section class="section bg-primary-light blog-section">
    <div class="container-fluid">
        <div class="section-heading">
            <div class="row gy-3">
                <div class="col-12 col-sm text-center">
                    <h2>Recent Blogs</h2>
                </div>
                 <div class="col-auto align-self-center">
                        <a href="{{route('blog')}}" class="orangeLink">Read all blogs</a>
                    </div>     
            </div>
        </div>
        <div class="properties-wrapper">
            <div class="swiper-main-outer">
                <div class="swiper swiper-blog">
                    <div class="swiper-wrapper">
                        @foreach($blogs as $blog)
                            <div class="swiper-slide">
                                <a href="{{ route('blog.detail', $blog->slug) }}" class="card card-blog">
                                    <div class="imgBox">
                                        <time>{{ \Carbon\Carbon::parse($blog->date)->format('d M, Y') }}</time>
                                        @php
                                            $imagePath = public_path('storage/blog/' . ($blog->image ?? ''));
                                        @endphp
                                        @if(!empty($blog->image) && file_exists($imagePath))
                                            <img loading="lazy" src="{{ asset('storage/blog/' . $blog->image) }}" alt="{{ $blog->title }}">
                                        @else
                                            <img loading="lazy" src="{{ asset('assets/website/images/placeholder.jpg') }}" alt="Placeholder">
                                        @endif
                                    </div>
                                    <div class="content">
                                        <h3>{{ Str::limit($blog->title, 50) }}</h3>
                                        <a href="{{ route('blog.detail', $blog->slug) }}"><span class="linkTxt">Learn more +</span></a>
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


   @if ($reviews->isNotEmpty() && $reviews->whereNotNull('comment')->isNotEmpty())
<section class="section testimonials-section pb-0">
    <div class="container-fluid">
        <div class="section-heading">
            <div class="row gy-3">
                <div class="col-12 col-sm">
                    <h2>Guest Comments</h2>
                </div>
            </div>
        </div>
        <div class="properties-wrapper">
            <div class="swiper-main-outer">
                <div class="swiper swiper-testimonials">
                    <div class="swiper-wrapper">
                        @forelse ($reviews as $review)
                            @if(!empty($review->comment))
                            <div class="swiper-slide">
                                <div class="row g-4 flex-lg-row-reverse">
                                    <div class="col-12 col-lg-7">
                                        <div class="imgBox">
                                           @if($review->file_type == 'images' && $review->file)
                                               <img src="{{ asset('storage/review/images/' . $review->file) }}" alt="{{ $review->guest_name }}'s review">
                                            @elseif($review->file_type == 'video' && $review->file)
                                            <img src="{{ asset('storage/review/banner_images/' . $review->banner_image) }}" alt="">
                                            <a href="{{ asset('storage/review/videos/' . $review->file) }}" class="videoUrl" class="video-control" data-fancybox data-custom-class="pop-video">
                                                <div class="videoIcon">
                                                    <span class="icon-play"></span>
                                                </div>    
                                            </a>         
                                            @else
                                                <img src="{{ asset('assets/website/images/placeholder.jpg') }}" alt="No media available">
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-5">
                                        <div class="card card-testimonials">
                                            <div class="card-body box-content">
                                                <p>{{ $review->comment ?? '' }}</p>
                                            </div>
                                            <div class="card-footer box-person">
                                                <h4>{{ $review->guest_name ?? '' }}</h4>
                                                <p>{{ $review->PropertyUnit->unit_name_website ?? '' }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @empty
                            {{-- Do not display anything --}}
                        @endforelse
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



    <section class="section section-footerBoxes">
        <div class="container-fluid">            
            <div class="row g-4">
                <div class="col-12 col-lg-6">
                    <div class="card card-rounded bg-primary-light h-100 text-center">
                        <div class="card-body">
                            <h2>List Your Property With Us!</h2>
                            <p>Become a part of our vibrant community to <b>transform your property</b> into a destination of choice.</p>
                        </div>
                        <div class="card-footer mt-4">
                            <a href="{{route('list.property')}}" class="btn btn-outline-dark hasIcon">List Your Property</a>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="card card-rounded bg-primary-light h-100 text-center">
                        <div class="card-body">
                            <h2>Let Us Manage Your Property!</h2>
                            <p>Experience <b>hassle-free property ownership</b> while we expertly handle everything from tenant management to maintenance.</p>
                        </div>
                        <div class="card-footer mt-4">
                            <a href="{{route('contactus.form')}}" class="btn btn-outline-dark hasIcon">Get in Touch</a>
                        </div>
                    </div>
                </div>                
            </div>
        </div>
    </section>    
    
    <script>
        document.addEventListener('DOMContentLoaded', () => { 
            $(".offer-code .btn").each(function(){
                var clipboard = new ClipboardJS(this);
                clipboard.on('success', function(e) {
                    //let el = e.trigger

                    $(e.trigger).addClass("active");

                    setTimeout(() => {
                    // console.log("el", el)
                        $(e.trigger).removeClass("active");
                    }, 1000);

                    e.clearSelection();
                });

            })


            const filterSwiper = new Swiper('.swiper-filter', {
                slidesPerView: "auto",
                freeMode: true,
                watchSlidesProgress: true,
            })


            // const heroThumbSwiper = new Swiper('.thumbnails', {
            //     //loop: true,
            //     spaceBetween: 20,
            //     slidesPerView: 3.7, // base value, overridden by breakpoints
            //    // freeMode: true,
            //     watchSlidesProgress: true,
            //     breakpoints: {
            //         0: {
            //             slidesPerView: 3,
            //         },
            //         768: {
            //             slidesPerView: 4,
            //         },
            //         991: {
            //             slidesPerView: 5,
            //         },
            //         1199: {
            //             slidesPerView: 3.7,
            //         }
            //     }
            // });
            const heroSwiper = new Swiper('.hero-banner-swiper', {
                loop: true,
                slidesPerView: 1,
                effect: "fade",
                fadeEffect: {
                    crossFade: true
                },
                 navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
                /* autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                thumbs: {
                    swiper: heroThumbSwiper,
                }, */
            })


            //let PropertySwiperElement = document.querySelectorAll('.swiper-property')

            var swiper = new Swiper(".swiper-location", {
                spaceBetween: 32,
                grabCursor: true,
                pagination: {
                    el: ".location-section .controls .swiper-pagination",
                    type: "fraction",
                    
                    formatFractionCurrent: (n) => (n < 10 ? "0" + n : n),
                    formatFractionTotal: (n) => (n < 10 ? "0" + n : n),
                },
                navigation: {
                    nextEl: ".location-section .controls .swiper-outer-next",
                    prevEl: ".location-section .controls .swiper-outer-prev",
                },
                breakpoints: {
                    360: {
                        slidesPerView: 2,
                        spaceBetween: 10,
                    },
                    992: {
                        slidesPerView: 3,
                        spaceBetween: 32,
                    },
                    1350: {
                        slidesPerView: 4,
                    },
                    1700: {
                        slidesPerView: 5,
                    }
                }
            });

            var swiper = new Swiper(".swiper-property", {
                spaceBetween: 32,
                grabCursor: true,
                pagination: {
                    el: ".location-section .controls .swiper-pagination",
                    type: "fraction",
                    
                    formatFractionCurrent: (n) => (n < 10 ? "0" + n : n),
                    formatFractionTotal: (n) => (n < 10 ? "0" + n : n),
                },
                navigation: {
                    nextEl: ".location-section .controls .swiper-outer-next",
                    prevEl: ".location-section .controls .swiper-outer-prev",
                },
                breakpoints: {
                    320: {
                        slidesPerView: 1,
                    },
                    992: {
                        slidesPerView: 2,
                    },
                    1350: {
                        slidesPerView: 3,
                    },
                    1700: {
                        spaceBetween: 25,
                        slidesPerView: 4,
                    }
                }
            });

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
                    992: {
                        slidesPerView: 2,
                    },
                    1350: {
                        slidesPerView: 3,
                    },
                    1700: {
                        spaceBetween: 40,
                        slidesPerView: 3,
                    }
                }
            });

            var swiper = new Swiper(".swiper-blog", {
                spaceBetween: 32,
                grabCursor: true,
                pagination: {
                    el: ".blog-section .controls .swiper-pagination",
                    type: "fraction",
                    
                    formatFractionCurrent: (n) => (n < 10 ? "0" + n : n),
                    formatFractionTotal: (n) => (n < 10 ? "0" + n : n),
                },
                navigation: {
                    nextEl: ".blog-section .controls .swiper-outer-next",
                    prevEl: ".blog-section .controls .swiper-outer-prev",
                },
                breakpoints: {
                    320: {
                        slidesPerView: 1,
                    },
                    992: {
                        slidesPerView: 2,
                    },
                    1350: {
                        slidesPerView: 4,
                    },
                    1700: {
                        spaceBetween: 40,
                        slidesPerView: 4,
                    }
                }
            });

            var swiper = new Swiper(".swiper-testimonials", {
                spaceBetween: 32,
                slidesPerView: 1,
                grabCursor: true,
                pagination: {
                    el: ".testimonials-section .controls .swiper-pagination",
                    type: "fraction",
                    formatFractionCurrent: (n) => (n < 10 ? "0" + n : n),
                    formatFractionTotal: (n) => (n < 10 ? "0" + n : n),
                },
                navigation: {
                    nextEl: ".testimonials-section .controls .swiper-outer-next",
                    prevEl: ".testimonials-section .controls .swiper-outer-prev",
                }        
            });
            

            new Swiper(".swiper-property-image", {
                spaceBetween: 30,
                // allowTouchMove: false,
                pagination: {
                    el: ".swiper-property-image .swiper-pagination",
                    dynamicBullets: true,
                    clickable: true
                },  
                navigation: {
                    nextEl: ".swiper-property-image .swiper-button-next",
                    prevEl: ".swiper-property-image .swiper-button-prev",
                },          
                mousewheel: {
                    enabled: true,  
                    forceToAxis: true             
                },
            });

            Fancybox.bind('[data-fancybox]', {});
            
            Fancybox.bind("[data-custom-fancy]", {
                hideScrollbar: true,
                closeButton: false,
            })


        })
    </script>
    @endsection