@extends('website.layouts.app')
@section('content')

<div class="breadcrum">
        <div class="container-fluid">
            <ul>
                <li><a href="{{route('index')}}">Home</a></li>
                <li>About</li>
            </ul>
    </div>
</div>
@foreach ( $aboutus as  $about )
    

<section class="section section-about">
   <div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-9">
            <h2 class="text-center">{{$about->title}}</h2>
            <p class="text-center">{!! $about->short_description !!}</p>
        </div>
    </div>
   </div>
</section>

<section>
    <div class="container-fluid p-0">
        <div class="row">
            <!-- <div class="col-12"> -->
            <img src="{{ asset('storage/' . $about->image) }}" alt="" class="img-fluid">
            <!-- </div> -->
        </div>
    </div>
</section>


<section class="section-why-us">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="row">
                    <div class="col-12 col-sm-6 col-md-4 col-lg-4 h-100 bottom-line">
                       <div class="why-box d-flex align-items-end">
                         <div class="icon">
                          <img id="propertiesIconPreview"
                                            src="{{ $about->properties_icon ? asset('storage/' . $about->properties_icon) : '' }}"
                                            alt="Properties Icon" width="100">
                        </div>
                         <div class="content">
                           <h3 class="our-numbers">{{$about->properties_count}}</h3>
                           <h4>{{$about->properties}}</h4>
                      </div>
                      <!-- <div class="right-line"></div> -->
                    </div>
                  </div>

                  <div class="col-12 col-sm-6 col-md-4 col-lg-4 h-100 bottom-line center-box">
                       <div class="why-box d-flex align-items-end ">
                         <div class="icon">
                             <img id="propertiesIconPreview"
                                            src="{{ $about->happy_guests_icon ? asset('storage/' . $about->happy_guests_icon) : '' }}"
                                            alt="Properties Icon" width="100">
                        </div>
                         <div class="content">
                           <h3 class="our-numbers">{{$about->happy_guests_count}}</h3>
                           <h4>{{$about->happy_guests}}</h4>
                      </div>
                      <!-- <div class="right-line second-line"></div> -->
                    </div>
                  </div>

                  <div class="col-12 col-sm-12 col-md-4 col-lg-4 h-100 last-box">
                       <div class="why-box d-flex align-items-end">
                         <div class="icon">
                              <img id="propertiesIconPreview"
                                            src="{{ $about->hosting_experience_icon ? asset('storage/' . $about->hosting_experience_icon) : '' }}"
                                            alt="Properties Icon" width="100">
                        </div>
                         <div class="content">
                           <h3 class="our-numbers">{{$about->hosting_experience_count}}</h3>
                           <h4>{{$about->hosting_experience}}</h4>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-content">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-12 text-center">
              {!! $about->description !!}
            </div>
        </div>
    </div>
</section>


<section class="section-our-team">
    <div class="container-fluid">            
        <div class="row g-4">
            <h2 class="text-center">Our Team</h2>
            @foreach ($teams as $index => $team)
            @php
                $descriptionWords = str_word_count(strip_tags($team->description));
                $preview = \Illuminate\Support\Str::words(strip_tags($team->description), 30, '...');
                $modalId = "team-modal-" . $index;
            @endphp

            <div class="col-12 col-md-6 col-lg-6">
                <div class="card card-team bg-primary-light h-100">
                    <div class="row">
                        <div class="col-12 col-lg-3 p-5 pb--0 img-sec">
                            <img src="{{ !empty($team->image) ? asset('storage/' . $team->image) : '' }}" alt="">
                        </div>
                        <div class="col-12 col-lg-9 py-0 py-lg-5 px-5">
                            <div class="member-detail">
                                <h3 class="member-name">{{ $team->name }}</h3>
                                <p>{{ $team->designation }}</p>
                            </div>
                            <div class="card-content">
                                @if ($descriptionWords > 30)
                                    <p>{{ $preview }}</p>
                                @else
                                    {!! $team->description !!}
                                @endif
                            </div>
                        </div>
                    </div>

                    @if ($descriptionWords > 30)
                    <div class="team-footer my-4 text-end">
                        <a href="#{{ $modalId }}" class="btn" data-fancybox>Learn more <span class="icon-arrow-up-right1"></span></a>
                    </div>

                    <!-- Fancybox Modal -->
                    <div style="display: none;" id="{{ $modalId }}">
                        <div class="p-4">
                            <h3>{{ $team->name }}</h3>
                            <p><strong>{{ $team->designation }}</strong></p>
                            {!! $team->description !!}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />


<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>

@endforeach
<script>
    document.addEventListener('DOMContentLoaded', () => {
    });
</script>
@endsection