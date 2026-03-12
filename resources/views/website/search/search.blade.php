@php
    $locations = getLocations();
@endphp

<div class="main-search-outer hero-search">
    <div class="main-search">
        <div class="row gy-lg-3 gx-0 text-start">
        
            <div class="col-12 col-lg-3 d-flex field-col dropdown position-relative location-wrapper">
                <button class="btn btn-location text-start search-field" id="locationBtnMain" type="button"
                    data-bs-toggle="dropdown" aria-expanded="false"
                    data-bs-offset="0,5" data-bs-display="static">
                    <span class="data-text">Location</span>
                </button>
                <div class="dropdown-menu">
                    <ul class="list-unstyled mb-0" id="locationItemsMain">
                        @foreach($locations as $location)
                            <li>
                                <a class="dropdown-item" href="#" data-id="{{ $location->slug_name ?? '' }}">
                                    {{ $location->location_name ?? '' }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            

            <div class="col-12 col-lg field-col d-flex position-relative date-column">
                <button class="btn text-start btn-checkin search-field form-control">
                    <div class="search-field-value js-checkin-text">Check-In</div>                     
                </button>
                <button class="btn text-start btn-checkout search-field form-control">                   
                    <div class="search-field-value js-checkout-text">Check-Out</div>
                </button>
                <div class="custom-dropdown calendar-dropdown">
                     <input id="hero-calendar" type="text" style="display:none;" />
                </div>
            </div>
            <div class="col-12 col-lg field-col position-relative">
                <div class="guest-wrapper" data-scope="main"> <!-- or data-scope="header" -->
                    <button class="btn btn-guest text-start search-field search-field-guest">
                        <div class="search-field-value" total-guests>1 Guest</div>
                    </button>  
                    <div class="custom-dropdown guests-counter guests-dropdown">
                        <ul class="list-unstyled m-0">
                            <li>
                                <div class="row flex-nowrap align-items-center">
                                    <div class="col">
                                        <div class="guests-title">
                                            <strong>Adults</strong>
                                            <small>Ages 10+</small>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <div class="counter">
                                            <a href="javascript:void(0)" class="btn counter-col c-minus disabled" data-type="adults" data-minus>
                                                <span class="icon-minus"></span>
                                            </a>
                                            <div class="counter-col">
                                                <input type="hidden" class="adults-count" name="" value="1" data-adults-value>
                                                <strong class="count-val">1</strong>
                                            </div>
                                            <a href="javascript:void(0)" class="btn counter-col c-plus" data-type="adults" data-plus>
                                                <span class="icon-plus"></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <div class="row flex-nowrap align-items-center">
                                    <div class="col">
                                        <div class="guests-title">
                                            <strong>Children</strong>
                                            <small>Ages 0 -10</small>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <div class="counter">
                                            <a href="javascript:void(0)" class="btn counter-col disabled c-minus" data-type="children" data-minus>
                                                <span class="icon-minus"></span>
                                            </a>
                                            <div class="counter-col">
                                                <input type="hidden" class="children-count" name="" value="0" data-children-value>
                                                <strong class="count-val">0</strong>
                                            </div>
                                            <a href="javascript:void(0)" class="btn counter-col c-plus" data-type="children" data-plus>
                                                <span class="icon-plus"></span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </li>                        
                        </ul>                    
                    </div>
                </div>
                
            </div> 
            <div class="col-12 col-lg-auto field-col position-relative">
                <button id="searchBtnMain" class="btn btn-primary btn-search w-100 text-white">
                    <i class="icon-search"></i><span></span>
                </button> 
            </div>           
        </div>
    </div>
</div>

<script>
     document.addEventListener("DOMContentLoaded", function () {
        let parentElClass = '.hero-search';    
        let inputCalendar = document.getElementById('hero-calendar');
        function resetDateInput(){
          $(parentElClass).find(".js-checkin-text,.js-checkout-text").removeClass('hasValue').text("Add dates");
          datepickerHero.clear();
          datepickerHero.clearDatepicker();
        }        
       
        window.datepickerHero = new HotelDatepicker(inputCalendar, {
            inline: true,
            moveBothMonths: true,           
            // minNights: 4,
            clearButton: true,
            showTopbar: true,
            topbarPosition: 'bottom',
            onSelectRange: function() {
                let startDate = fecha.format(this.start, `Do MMM`);
                let endDate = fecha.format(this.end, `Do MMM`);
                $(parentElClass).find(".js-checkin-text").addClass('hasValue').html(startDate);
                $(parentElClass).find(".js-checkout-text").addClass('hasValue').html(endDate);   
                //calendarBtn.toggle();             
            } ,
            onDayClick: function() {                
                if(this.start){
                    //$(".btn-end-date span").text("Departure");
                    let startDate = fecha.format(this.start, `Do MMM`);
                    $(parentElClass).find(".js-checkin-text").addClass('hasValue').text(startDate).parent().removeClass('active');
                    $(parentElClass).find(".js-checkout-text").parent().addClass('active');
                }
                if(this.end){
                    let endDate = fecha.format(this.end, `Do MMM`);
                    $(parentElClass).find(".js-checkout-text").addClass('hasValue').text(endDate); 
                }
                if(this.start && this.end){
                    $(parentElClass).find(".js-checkin-text,.js-checkout-text").parent().removeClass('active');
                }
                if(!this.start && !this.end){
                    resetDateInput()
                }
            }         
        });

        
        $(datepickerHero.datepicker).find(".datepicker__clear-button").text("Clear Dates")
        $(datepickerHero.datepicker).find(".datepicker__buttons").append('<button type="button" class="btn btn-link close-datepicker">Close</button>');

        $(document).on("click",".close-datepicker", function(){
            $(parentElClass).find(".js-checkin-text,.js-checkout-text").parent().removeClass('active');
        })

        inputCalendar.addEventListener(
            "afterClear",
            function () {
                resetDateInput();
            },
            false
        );

        $(".clear-dates").on("click",function(e){
            e.stopPropagation();
            resetDateInput();
        });
        
    });
</script>

