
<div class="main-search-outer py-5 header-calendar-search" data-main-search>
    <span role="button" class="ms-auto close-btn lh-1 fs-1 fw-light ps-3"><i class="icon-clear"></i></span>
    <div class="main-search">
        <div class="row gy-lg-3 gx-0">
            <div class="col-12 col-lg-3 d-flex field-col dropdown position-relative location-wrapper">
                <button class="btn btn-location text-start search-field" id="locationBtnHeader" type="button"
                    data-bs-toggle="dropdown" aria-expanded="false"
                    data-bs-offset="0,5" data-bs-display="static">
                    <span class="data-text">
                        {{ $locations->firstWhere('slug_name', $selectedLocation)?->location_name ?? 'Location' }}
                    </span>
                </button>
                <div class="dropdown-menu">
                    <ul class="list-unstyled mb-0" id="locationItemsHeader">
                        @foreach($locations as $location)
                            <li>
                                <a class="dropdown-item {{ $selectedLocation === $location->slug_name ? 'active' : '' }}"
                                    href="#" data-id="{{ $location->slug_name }}">
                                     {{ $location->location_name }}
                                 </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            

            <div class="col-12 col-lg field-col d-flex position-relative date-column">
                <button class="btn text-start btn-checkin search-field form-control"  data-search-id="dates">
                    <div class="search-field-value js-checkin-text">
                        @if (!empty($checkIn))
                        {{ date("jS M", strtotime($checkIn))  }}
                        @else
                        Check-In
                        @endif
                    </div>                     
                </button>
                <button class="btn text-start btn-checkout search-field form-control" data-search-id="dates">                   
                    <div class="search-field-value js-checkout-text">
                        @if (!empty($checkOut))
                        {{ date("jS M", strtotime($checkOut))  }}
                        @else
                        Check-Out
                        @endif
                    </div>
                </button>
                <div class="custom-dropdown calendar-dropdown">
                     <input id="header-calendar" type="text" style="display:none;" value="@if(request('check_in')){{ date('Y-m-d', strtotime(request('check_in'))) . ' - ' . date('Y-m-d', strtotime(request('check_out'))) }}@endif" />
                </div>
            </div>
            <div class="col-12 col-lg field-col position-relative">
                <div class="guest-wrapper" data-scope="header"> <!-- or data-scope="header" -->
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
                                                <input type="hidden" class="adults-count" name="" value="{{ $adults ?? 1 }}" data-adults-value>
                                                <strong class="count-val">{{ $adults ?? 1 }}</strong>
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
                                                <input type="hidden" class="children-count" name="" value="{{ $children ?? 0 }}" data-children-value>
                                                <strong class="count-val">{{ $children ?? 0 }}</strong>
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
                <button id="searchBtnHeader" class="btn btn-primary btn-search w-100">
                    <i class="icon-search"></i>
                </button> 
            </div>           
        </div>

    </div>
</div>

<script>
     document.addEventListener("DOMContentLoaded", function () {
        let parentElClass = '.header-calendar-search';    
        let inputCalendar = document.getElementById('header-calendar');
        function resetDateInput(){
            $(parentElClass).find(".js-checkin-text,.js-checkout-text").removeClass('hasValue').text("Add dates");
          datepickerHeader.clear();        
        }        
       
        window.datepickerHeader = new HotelDatepicker(inputCalendar, {
            inline: true,
            moveBothMonths: true,           
            // clearButton: true,
            // minNights: 4,
            clearButton: true,
            showTopbar: true,
            topbarPosition: 'bottom',
            onSelectRange: function() {
                let startDate = fecha.format(this.start, `Do MMM`);
                let endDate = fecha.format(this.end, `Do MMM`);
                $(parentElClass).find(".js-checkin-text").text(startDate);
                $(parentElClass).find(".js-checkout-text").text(endDate);   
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

        $(datepickerHeader.datepicker).find(".datepicker__clear-button").text("Clear Dates")
        $(datepickerHeader.datepicker).find(".datepicker__buttons").append('<button type="button" class="btn btn-link close-datepicker">Close</button>');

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


        $(document).on('click', '[data-small-search]', function(e){
            let dataType = $(e.target).data('type')
            setTimeout(() => {
                if(dataType == 'search'){
                    $(`[data-search-id="location"]`).trigger('click')
                }
                else{
                    if(dataType == 'dates'){
                        $(`[data-search-id="${dataType}"]`).first().trigger('click')
                    }
                    else{
                        $(`[data-search-id="${dataType}"]`).trigger('click')
                    } 
                } 
            }, 100)
        })

        $('[data-scope]').each(function () {
    let scope = $(this);

    function updateGuestSummary() {
        let adults = parseInt(scope.find('[data-adults-value]').val());
        let children = parseInt(scope.find('[data-children-value]').val());
        let totalGuests = adults + children;
        scope.find('[total-guests]').text(
            totalGuests === 1 ? '1 Guest' : `${totalGuests} Guests`
        );
    }

    function toggleButtons(dataType, value) {
        let counter = scope.find(`[data-type="${dataType}"]`).closest('.counter');
        let minusBtn = counter.find('[data-minus]');
        let plusBtn = counter.find('[data-plus]');

        if (dataType === 'adults') {
            value <= 1 ? minusBtn.addClass('disabled') : minusBtn.removeClass('disabled');
        } else if (dataType === 'children') {
            value <= 0 ? minusBtn.addClass('disabled') : minusBtn.removeClass('disabled');
            value >= 4 ? plusBtn.addClass('disabled') : plusBtn.removeClass('disabled');
        }
    }

    // Initial setup
    toggleButtons('adults', parseInt(scope.find('[data-adults-value]').val()));
    toggleButtons('children', parseInt(scope.find('[data-children-value]').val()));
    updateGuestSummary();

    // Click handlers
    scope.find('[data-plus], [data-minus]').on('click', function () {
        let el = $(this);
        let dataType = el.data('type');
        let parent = el.closest('.counter');
        let input = parent.find(`[data-${dataType}-value]`);
        let countDisplay = parent.find('.count-val');
        let value = parseInt(input.val());

        if (el.hasClass('c-plus')) value++;
        else value--;

        if (dataType === 'adults') value = Math.max(1, value);
        else if (dataType === 'children') value = Math.min(Math.max(0, value), 4);

        input.val(value);
        countDisplay.text(value);

        toggleButtons(dataType, value);
        updateGuestSummary();
    });
});


    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
    function setupLocationDropdown(locationBtnId, locationItemsId, searchBtnId, scopeSelector) {
    const locationBtn = document.getElementById(locationBtnId);
    const locationItems = document.querySelectorAll(`#${locationItemsId} .dropdown-item`);
    const searchBtn = document.getElementById(searchBtnId);
    const scope = document.querySelector(scopeSelector); 
    let selectedLocationSlug = '';
    locationItems.forEach(item => {
            if (item.classList.contains('active')) {
                selectedLocationSlug = item.getAttribute('data-id');
            }

            item.addEventListener("click", function (e) {
                e.preventDefault();
                locationItems.forEach(i => i.classList.remove('active'));

                selectedLocationSlug = this.getAttribute('data-id');
                this.classList.add("active");

                const selectedText = this.textContent.trim();
                locationBtn.querySelector('.data-text').textContent = selectedText;
            });
        });

    searchBtn?.addEventListener("click", function () {
        console.log(selectedLocationSlug,"selectedLocationSlug");
        if (!selectedLocationSlug) {
            alert("Please select Location");
            return;
        }

        let calendar = window.datepickerHero || window.datepickerHeader;
        const startDate = calendar?.start
            ? fecha.format(calendar.start, "YYYY-MM-DD")
            : "";
        const endDate = calendar?.end
            ? fecha.format(calendar.end, "YYYY-MM-DD")
            : "";

        // ЪДа Get guest counts from this scope
        const adults = scope.querySelector('[data-adults-value]')?.value || 0;
        const children = scope.querySelector('[data-children-value]')?.value || 0;
        const totalGuest = Number(adults) + Number(children); 
        const queryParams = new URLSearchParams({
            location: selectedLocationSlug,
            locationName: selectedLocationSlug,
            type: 'search',
            check_in: startDate,
            check_out: endDate,
            adults: adults,
            children: children,
            total_guests: totalGuest,
        }).toString();

        window.location.href = `/property-list?${queryParams}`;
    });
}


        setupLocationDropdown("locationBtnMain", "locationItemsMain", "searchBtnMain", "[data-scope='main']");
        setupLocationDropdown("locationBtnHeader", "locationItemsHeader", "searchBtnHeader", "[data-scope='header']");

    });

</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
    


    // const sort = $('#sort_order').val() || 'low_to_high';
    // const sortText = sort === 'high_to_low' ? 'Price: High to Low' : 'Price: Low to High';

    // $('#sortDropdownBtn').html(sortText + ' <span class="icon-chevron-down"></span>');

   
    /* $(document).on('click', '.sort-option', function () {
        const selectedSort = $(this).data('sort');
        const text = selectedSort === 'high_to_low' ? 'Price: High to Low' : 'Price: Low to High';
        $('#sort_order').val(selectedSort);
        $('#sortDropdownBtn').html(text + ' <span class="icon-chevron-down"></span>');
        applyFilters(true);
    });
 */

        const sortVal = $('#sort_order').val();
        $('.filter-select-price').val(sortVal);

        // ✅ Listen to dropdown change
        $(document).on('change', '.filter-select-price', function () {
            const selectedSort = $(this).val();

            if (selectedSort === 'low_to_high' || selectedSort === 'high_to_low') {
                $('#sort_order').val(selectedSort);
                applyFilters(true);
            }
        });

        const ratingSortVal = $('#rating_sort_order').val();
$('#ratingSortSelect').val(ratingSortVal || ''); 


        $(document).on('change', '#ratingSortSelect', function () {
            const selectedRatingSort = $(this).val();

            if (selectedRatingSort === 'rating_high_to_low' || selectedRatingSort === 'rating_low_to_high') {
                $('#rating_sort_order').val(selectedRatingSort);
                applyFilters(true);
            }
        });




        const minPriceInit = parseInt(document.getElementById('min_price').value) || 1000;
        const maxPriceInit = parseInt(document.getElementById('max_price').value) || 150000;
    
        let priceSlider = document.getElementById('range-slider');
        let bedroomCount = parseInt($('#bedroomsInput').val()) || 1;
    
        // 🟢 PRICE SLIDER SETUP
        if (priceSlider) {
            noUiSlider.create(priceSlider, {
                start: [minPriceInit, maxPriceInit],
                connect: true,
                step: 500,
                range: {
                    'min': 1000,
                    'max': 150000
                },
                tooltips: false,
                format: {
                    to: value => Math.round(value),
                    from: value => Math.round(value)
                }
            });
    
            // Update values on slide
            priceSlider.noUiSlider.on('update', function (values) {
                let min = Math.round(values[0]);
                let max = Math.round(values[1]);
    
                $('.pi-min-val span').text(min);
                $('.pi-max-val span').text(max);
    
                $('#min_price').val(min);
                $('#max_price').val(max);
            });
    
            // Apply filter when released
            priceSlider.noUiSlider.on('change', function () {
                applyFilters(true);
            });
        }
    
        // 🛏️ BEDROOM INCREMENT / DECREMENT
        $('.rooms-increment').on('click', function () {
            bedroomCount++;
            updateBedroomUI();
            applyFilters(true);
        });
    
        $('.rooms-decrement').on('click', function () {
            if (bedroomCount > 1) {
                bedroomCount--;
                updateBedroomUI();
                applyFilters(true);
            }
        });
    
        function updateBedroomUI() {
            $('#bedroomCountDisplay').text(bedroomCount);
            $('#bedroomsInput').val(bedroomCount);
        }
        let currentPage = 1;
        const itemsPerPage = 24;
        $(document).on('click', '#loadMoreButton', function (e) {
            e.preventDefault();
            currentPage += 1;
            applyFilters(false);
        });
        
    
        // 📦 MASTER FILTER FUNCTION
        function applyFilters(reset = true) {
            const currentParams = new URLSearchParams(window.location.search);
            // if (reset) {
            //    currentPage = 1;
            // }
            
            const totalItems = currentPage * itemsPerPage;
            currentParams.set('limit', totalItems); 
            currentParams.set('page', 1); 
            currentParams.set('available', 'other_regions');
            // Property Type
            // const propertyType = $('input[name="property_type"]:checked').val();
            // if (propertyType) {
            //     currentParams.set('property_type', propertyType);
            // } else {
            //     currentParams.delete('property_type');
            // }
            
            
            const propertyType = [];
            $('input[name="property_type[]"]:checked').each(function () {
                propertyType.push($(this).val());
            });
            if (propertyType.length > 0) {
                currentParams.set('property_type', propertyType.join(','));
            } else {
                currentParams.delete('property_type');
            }
            
            
    
            // Locations (multiple)
            const locations = [];
            $('input[name="location[]"]:checked').each(function () {
                locations.push($(this).val());
            });
            if (locations.length > 0) {
                currentParams.set('location', locations.join(','));
            } else {
                currentParams.delete('location');
            }
    
            // Amenities (array)
            currentParams.delete('amenities[]');
            $('input[name="amenities[]"]:checked').each(function () {
                currentParams.append('amenities[]', $(this).val());
            });
    
            // Bedrooms
            if (bedroomCount > 0) {
                currentParams.set('bedrooms', bedroomCount);
            } else {
                currentParams.delete('bedrooms');
            }
    
            // Price Range
            const minPrice = $('#min_price').val();
            const maxPrice = $('#max_price').val();
            if (minPrice && maxPrice) {
                currentParams.set('min_price', minPrice);
                currentParams.set('max_price', maxPrice);
            } else {
                currentParams.delete('min_price');
                currentParams.delete('max_price');
            }
    
            //  SORT ORDER
            const sortOrder = $('#sort_order').val();
            if (sortOrder) {
                currentParams.set('sort', sortOrder);
            } else {
                currentParams.delete('sort');
            }


            // 🔁 Rating Sort
            const ratingSort = $('#rating_sort_order').val();
            if (ratingSort) {
                currentParams.set('rating_sort', ratingSort);
            } else {
                currentParams.delete('rating_sort');
            }


            const newUrl = "{{ route('property-list') }}?" + currentParams.toString();
            window.history.pushState({ path: newUrl }, '', newUrl);
    
            $.ajax({
                url: "{{ route('property-list') }}",
                type: "GET",
                data: currentParams.toString(),
                beforeSend: function () {
                    $('#propertyListContainer').html('<div class="text-center my-5"><img src="{{ asset("assets/website/images/833.gif") }}" alt="Loading..." /></div>');
                    $('#loadMoreButton').hide();
                },
                success: function (response) {
                    if (response.html && response.totalStays !== undefined) {
                        $('h4.other_regions').remove();
                        $('#propertyListContainer').html(response.html); // ✅ replace list

                        const loaded = $('#propertyListContainer .property-card').length;
                        const total = response.totalStays;
                        const propertyCount = response.propertyCount;
                      //  let stayText = total == 0 ? 'No Stays Found' : total + (total == 1 ? ' Stay' : ' Stays');
                      
                      
                      let stayText = total == 0
                                ? 'No Stays Found'
                                : `${propertyCount} out of ${total} ${total == 1 ? 'Stay' : 'Stays'}`;
                            
                            $('#totalStays').text(stayText);
                      
                        $('#totalStays').text(stayText);

                        // === Button show/hide logic ===
                        if (loaded >= total) {
                            $('#loadMoreButton').hide();
                        } else {
                            $('#loadMoreButton').show();
                        }

                        const currentSort = $('#sort_order').val();
                        $('.sort-option').removeClass('active');
                        $('.sort-option').each(function () {
                            if ($(this).data('sort') === currentSort) {
                                $(this).addClass('active');
                            }
                        });



                        setTimeout(() => isRefresh(), 200);
                    } else {
                        $('h4.other_regions').remove();
                        $('#propertyListContainer').html('<div class="text-center my-5 text-warning">No properties found.</div>');
                        $('#totalStays').text('No Stays Found');
                        $('#loadMoreButton').hide();
                    }
                    setTimeout(function() {
                        isRefresh();
                    }, 200);
                },

                error: function () {
                    $('#propertyListContainer').html('<div class="text-center my-5 text-danger">Something went wrong!</div>');
                     $('#totalStays').text('Error loading stays');
                }
            });
        }
    
        // 🧲 Trigger filter on property type/location/amenity checkbox change
        $(document).on('change', 'input[name="property_type[]"], input[name="location[]"], input[name="amenities[]"]', function () {
            applyFilters(true);
        });


        function isRefresh(){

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
        }
        function toggleLoadMoreButton() {
        const totalStays = parseInt($('#totalStays').text().replace(/\D/g,'')) || 0; 
        const loaded = $('#propertyListContainer .property-card').length;

        if (loaded >= totalStays || totalStays === 0) {
            $('#loadMoreButton').hide();
        } else {
            $('#loadMoreButton').show();
        }
    }
    toggleLoadMoreButton();
    $(document).ready(function(){
        toggleLoadMoreButton();
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const allHomesCheckbox = document.querySelector('.all-homes');
    const otherCheckboxes = document.querySelectorAll('.home-type');
    otherCheckboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            const anyChecked = Array.from(otherCheckboxes).some(box => box.checked);
            allHomesCheckbox.checked = !anyChecked;
        });
    });
    allHomesCheckbox.addEventListener('change', function () {
        if (this.checked) {
            otherCheckboxes.forEach(box => box.checked = false);
        }
    });
});
</script>