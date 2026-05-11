<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Houses Place · buy & rent</title>
    <!-- Tailwind CSS via CDN + a touch of custom style for dropdown -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome icons (optional but nice) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* smooth hover, simple dropdown toggle */
        .dropdown-menu.show {
            display: block;
        }
        /* subtle transition for property cards */
        .property-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .property-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        @tailwind base;
        @tailwind components;
        @tailwind utilities;

        .carousel {
            overflow-x: scroll;
            scroll-snap-type: x mandatory;
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
        }

        .carousel-item {
            flex: 0 0 100%;
            scroll-snap-align: start;
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 bg-gray-50">

    <!-- ========== NAVBAR ========== -->
    <nav class="bg-white shadow-sm sticky top-0 z-30">
        <div class="container mx-auto px-4 md:px-6 py-3 flex items-center justify-between">
            <!-- left side: logo + dropdown -->
            <div class="flex items-center space-x-5">
                <!-- logo (houses place) -->
                <a href="#" class="flex items-center space-x-2 text-2xl font-bold text-indigo-700">
                    <i class="fas fa-home"></i>
                    <span class="hidden sm:inline">HousesPlace</span>
                </a>

                <!-- dropdown menu (sign in as seller / user) on the left -->
                <div class="relative" id="signinDropdownContainer">
                    <button id="dropdownToggleButton" class="flex items-center space-x-1 bg-gray-100 hover:bg-gray-200 text-gray-800 font-medium py-2 px-4 rounded-full transition text-sm border border-gray-300">
                        <i class="fas fa-user-circle"></i>
                        <span>Sign In/out</span>
                        <i class="fas fa-chevron-down text-xs ml-1"></i>
                    </button>
                    <!-- dropdown menu (hidden by default) -->
                    <div id="dropdownMenu" class="absolute left-0 mt-2 w-56 bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden hidden z-40">
                        @if(empty(Session::get('Selleremail')) && empty(Session::get('email')) )
                        <a href="/signupseller" class="block px-5 py-3 text-sm hover:bg-indigo-50 hover:text-indigo-700 transition flex items-center space-x-2">
                            <i class="fas fa-store-alt w-5"></i>
                            <span>Sign in as seller</span>
                            
                        </a>
                        <a href="/signup" class="block px-5 py-3 text-sm hover:bg-indigo-50 hover:text-indigo-700 transition flex items-center space-x-2 border-t border-gray-100">
                            <i class="fas fa-user w-5"></i>
                            <span>Sign in as user</span>
                        </a>
                        @else
                           <a href="/signout" class="block px-5 py-3 text-sm hover:bg-indigo-50 hover:text-indigo-700 transition flex items-center space-x-2 border-t border-gray-100">
                            <i class="fas fa-user w-5"></i>
                            <span>signout</span>
                            </a> 
                        @endif
                    </div>

                    
                   
                </div>
                @if(!empty(Session::get('Selleremail')) )
                 <a href="/addproperty" class="flex items-center space-x-1 bg-green-100 hover:bg-green-200 text-gray-800 font-medium py-2 px-4 rounded-full transition text-sm border border-gray-300">
                        Add a property
                 </a>
                @endif
                 @if(!empty(Session::get('Selleremail')) )
                 <a href="/removeproperty" class="flex items-center space-x-1 bg-green-100 hover:bg-green-200 text-gray-800 font-medium py-2 px-4 rounded-full transition text-sm border border-gray-300">
                    Remove a property
                 </a>
                @endif
                @if(!empty(Session::get('Selleremail')) )
                 <a href="/SellerMessages" class="flex items-center space-x-1 bg-green-100 hover:bg-green-200 text-gray-800 font-medium py-2 px-4 rounded-full transition text-sm border border-gray-300">
                    Replay Messages
                 </a>
                @endif
                 @if(!empty(Session::get('email')) )
                 <a href="/Messages" class="flex items-center space-x-1 bg-green-100 hover:bg-green-200 text-gray-800 font-medium py-2 px-4 rounded-full transition text-sm border border-gray-300">
                        Messages
                 </a>
                @endif
            </div>

            <!-- optional placeholder on the right (empty to keep balance) -->
            <div class="text-gray-400 text-sm hidden md:block">
                <i class="fas fa-phone-alt mr-1"></i> 1-800-HOMES
            </div>
        </div>
    </nav>

    <!-- ========== HERO with main house image + overlay box (logo+name) ========== -->
    <section class="relative w-full h-[400px] md:h-[500px] bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1580587771525-78b9dba3b914?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80');">
        <!-- dark overlay for better text readability (optional) -->
        <div class="absolute inset-0 bg-black/30"></div>
        
        <!-- floating box with page logo and name (ABOVE the image) -->
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="bg-white/90 backdrop-blur-sm p-8 md:p-10 rounded-2xl shadow-2xl text-center max-w-md mx-4 border border-white/30">
                <div class="text-indigo-700 text-6xl mb-3">
                    <i class="fas fa-home"></i>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold text-gray-800">HousesPlace</h1>
                <p class="text-lg text-gray-600 mt-2">find your next home or investment</p>
                <div class="w-16 h-1 bg-indigo-500 mx-auto mt-4 rounded-full"></div>
            </div>
        </div>
    </section>

    <!-- ========== ABOUT US section ========== -->
    <section class="container mx-auto px-4 md:px-6 py-12 md:py-16">
        <div class="max-w-3xl mx-auto text-center">
            <h2 class="text-3xl md:text-4xl font-semibold text-gray-800 mb-4">About us</h2>
            <div class="w-20 h-1 bg-indigo-600 mx-auto mb-6 rounded-full"></div>
            <p class="text-gray-600 text-lg leading-relaxed">
                At HousesPlace, we connect people with their perfect property — whether it's a cozy home, a modern apartment, or a commercial store. 
                Our platform makes it easy to browse, contact owners, and schedule visits. Trusted by thousands since 2020.
            </p>
        </div>
    </section>

    <!-- ========== BUY / RENT TOGGLE BUTTONS ========== -->
    <div class="container mx-auto px-4 md:px-6 flex justify-center space-x-4 mb-8">
        <button id="btnBuy" class="toggle-btn bg-indigo-600 text-white px-8 py-3 rounded-full font-semibold shadow-md hover:bg-indigo-700 transition flex items-center space-x-2 text-lg">
            <i class="fas fa-shopping-cart"></i>
            <span>Buy Houses</span>
        </button>
        <button id="btnRent" class="toggle-btn bg-white text-indigo-700 border-2 border-indigo-600 px-8 py-3 rounded-full font-semibold hover:bg-indigo-50 transition flex items-center space-x-2 text-lg">
            <i class="fas fa-key"></i>
            <span>Rent</span>
        </button>
    </div>

    <!-- ========== PROPERTY GRID (dynamic cards injected by JS) ========== -->
    <section class="container mx-auto px-4 md:px-6 pb-20">

    
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
             @foreach($propertys as $property)
             @if($property->status == 'buy')
               <div class="property-card bg-white rounded-2xl shadow-md overflow-hidden border border-gray-200 flex flex-col">
                            {{-- <img src="{{asset('img/james1.jpg')}}" alt="h" class="w-full h-48 object-cover"> --}}
                            <div class="relative">
                                <div class="carousel max-w-xl flex">
                                    <!-- Carousel items -->
                                    <div class="carousel-item">
                                        <img src="{{asset('img/'.$property->name.'1.jpg')}}" alt="Carousel Image 1"
                                            class="w-full h-96 object-cover">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="{{asset('img/'.$property->name.'2.jpg')}}" alt="Carousel Image 2"
                                            class="w-full h-96 object-cover">
                                    </div>
                                </div>

                                <!-- Carousel controls -->
                                <div class="absolute inset-y-0 left-0 flex items-center justify-start pl-4">
                                    <button
                                        class="carousel-control-prev bg-gray-800 hover:bg-gray-700 text-white rounded-full p-2 focus:outline-none">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                        </svg>
                                    </button>
                                </div>
                                <div class="absolute inset-y-0 right-0 flex items-center justify-end pr-4">
                                    <button
                                        class="carousel-control-next bg-gray-800 hover:bg-gray-700 text-white rounded-full p-2 focus:outline-none">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="p-5 flex-1 flex flex-col">
                                <div class="flex justify-between items-start">
                                    <h3 class="text-xl font-bold text-gray-800">{{ $property->location}}</h3>
                                    <span class="bg-indigo-100 text-indigo-800 text-xs font-semibold px-2 py-1 rounded-full">avaiable</span>
                                </div>
                                <p class="text-2xl font-semibold text-indigo-700 mt-2">{{ $property->expected_price}}$</p>
                                <p class="text-sm text-gray-500 mt-1 flex items-center"><i class="fas fa-map-marker-alt mr-1 text-gray-400"></i> City center / virtual</p>
                                @if(!empty(Session::get('email')))
                                <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                    <form method="post" action="/contactOwner" class="space-y-3">
                                        @csrf
                                        <label for="message" class="block text-sm font-medium text-gray-700">Your message</label>
                                        <textarea
                                            id="message"
                                            name="message"
                                            rows="4"
                                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                            placeholder="Write your message to the owner..."
                                            required
                                        ></textarea>
                                        <input type="number" value={{$property->seller_id}} hidden name="sellerid">
                                        <button
                                            type="submit"
                                            class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium py-2 px-3 rounded-lg transition flex items-center justify-center space-x-1"
                                        >
                                            <i class="fas fa-envelope"></i>
                                            <span>Contact owner</span>
                                        </button>
                                    </form>
                                    <button class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm font-medium py-2 px-3 rounded-lg transition flex items-center justify-center space-x-1 border border-gray-300">
                                        <i class="fas fa-calendar-check"></i>
                                        <span>Appointment</span>
                                    </button>
                                </div>
                                @else
                                 
                                    <span class="text-sm text-blue-500 mt-2  font-semibold" >please Sign Up to continue</span>
                                @endif
                            </div>
                 </div>
               @endif
            @endforeach      
        </div>
     
    </section>
    {{-- //rent --}}
     <section class="container mx-auto px-4 md:px-6 pb-20 hidden">
     
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
              @foreach($propertys as $property)
                 @if($property->status == 'rent')
                           <div class="property-card bg-white rounded-2xl shadow-md overflow-hidden border border-gray-200 flex flex-col">
                                {{-- <img src="{{asset('img/james1.jpg')}}" alt="h" class="w-full h-48 object-cover"> --}}
                                <div class="relative">
                                    <div class="carousel max-w-xl flex">
                                        <!-- Carousel items -->
                                        <div class="carousel-item">
                                            <img src="{{asset('img/'.$property->name.'1.jpg')}}" alt="Carousel Image 1"
                                                class="w-full h-96 object-cover">
                                        </div>
                                        <div class="carousel-item">
                                            <img src="{{asset('img/'.$property->name.'2.jpg')}}" alt="Carousel Image 2"
                                                class="w-full h-96 object-cover">
                                        </div>
                                    </div>

                                    <!-- Carousel controls -->
                                    <div class="absolute inset-y-0 left-0 flex items-center justify-start pl-4">
                                        <button
                                            class="carousel-control-prev bg-gray-800 hover:bg-gray-700 text-white rounded-full p-2 focus:outline-none">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                            </svg>
                                        </button>
                                    </div>
                                    <div class="absolute inset-y-0 right-0 flex items-center justify-end pr-4">
                                        <button
                                            class="carousel-control-next bg-gray-800 hover:bg-gray-700 text-white rounded-full p-2 focus:outline-none">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="p-5 flex-1 flex flex-col">
                                    <div class="flex justify-between items-start">
                                        <h3 class="text-xl font-bold text-gray-800">{{ $property->location}}</h3>
                                        <span class="bg-indigo-100 text-indigo-800 text-xs font-semibold px-2 py-1 rounded-full">avaiable</span>
                                    </div>
                                    <p class="text-2xl font-semibold text-indigo-700 mt-2">{{ $property->expected_price}}$</p>
                                    <p class="text-sm text-gray-500 mt-1 flex items-center"><i class="fas fa-map-marker-alt mr-1 text-gray-400"></i> City center / virtual</p>
                                    <div class="mt-5 flex flex-col sm:flex-row gap-3">
                                     @if(!empty(Session::get('email')))
                                      <form method="post" action="/contactOwner" class="space-y-3">
                                        @csrf
                                        <label for="message" class="block text-sm font-medium text-gray-700">Your message</label>
                                        <textarea
                                            id="message"
                                            name="message"
                                            rows="4"
                                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                            placeholder="Write your message to the owner..."
                                            required
                                        ></textarea>
                                        <input type="number" value={{$property->seller_id}} hidden name="sellerid">
                                        <button
                                            type="submit"
                                            class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium py-2 px-3 rounded-lg transition flex items-center justify-center space-x-1"
                                        >
                                            <i class="fas fa-envelope"></i>
                                            <span>Contact owner</span>
                                        </button>
                                    </form>
                                    <button class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-800 text-sm font-medium py-2 px-3 rounded-lg transition flex items-center justify-center space-x-1 border border-gray-300">
                                        <i class="fas fa-calendar-check"></i>
                                        <span>Appointment</span>
                                    </button>
                                     @else
                                 
                                    <span class="text-sm text-blue-500 mt-2  font-semibold" >please Sign Up to continue</span>
                                     @endif
                                </div>
                            </div>
                            </div>
                      @endif
                 @endforeach    
            </div>
         
    </section>

    <!-- tiny footer (optional) -->
    <footer class="bg-white border-t border-gray-200 py-6 text-center text-gray-500 text-sm">
        <p>© 2025 HousesPlace — imagine your dream property</p>
    </footer>

    <script>
        (function() {
            // ---------- DROPDOWN TOGGLE ----------
            const dropdownToggle = document.getElementById('dropdownToggleButton');
            const dropdownMenu = document.getElementById('dropdownMenu');
            
            if (dropdownToggle && dropdownMenu) {
                dropdownToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    dropdownMenu.classList.toggle('hidden');
                });

                // close dropdown when clicking outside
                document.addEventListener('click', function(event) {
                    if (!dropdownToggle.contains(event.target) && !dropdownMenu.contains(event.target)) {
                        dropdownMenu.classList.add('hidden');
                    }
                });
            }
            
            //images
             const carousel = document.querySelector('.carousel');
             const prevButton = document.querySelector('.carousel-control-prev');
             const nextButton = document.querySelector('.carousel-control-next');

             prevButton.addEventListener('click', () => {
                    carousel.scrollBy({
                        left: -carousel.offsetWidth,
                        behavior: 'smooth'
                    });
              });

             nextButton.addEventListener('click', () => {
                    carousel.scrollBy({
                        left: carousel.offsetWidth,
                        behavior: 'smooth'
                    });
             });

        

            
          
            
        })();

        document.addEventListener('DOMContentLoaded', function() {
            // Get the two toggle buttons
            const btnBuy = document.getElementById('btnBuy');
            const btnRent = document.getElementById('btnRent');

            // Select both property sections using the 'pb-20' class (unique to these sections)
            const sections = document.querySelectorAll('section.pb-20');
            const buySection = sections[0];   // First section = Buy Houses
            const rentSection = sections[1];  // Second section = Rent (initially hidden)

            // Helper function to set active section and button styles
            function setActive(section) {
                if (section === 'buy') {
                    // Show Buy section, hide Rent section
                    buySection.classList.remove('hidden');
                    rentSection.classList.add('hidden');

                    // Make Buy button active, Rent button inactive
                    btnBuy.classList.remove('bg-white', 'border-2', 'border-indigo-600', 'text-indigo-700');
                    btnBuy.classList.add('bg-indigo-600', 'text-white');

                    btnRent.classList.remove('bg-indigo-600', 'text-white');
                    btnRent.classList.add('bg-white', 'border-2', 'border-indigo-600', 'text-indigo-700');
                } else {
                    // Show Rent section, hide Buy section
                    rentSection.classList.remove('hidden');
                    buySection.classList.add('hidden');

                    // Make Rent button active, Buy button inactive
                    btnRent.classList.remove('bg-white', 'border-2', 'border-indigo-600', 'text-indigo-700');
                    btnRent.classList.add('bg-indigo-600', 'text-white');

                    btnBuy.classList.remove('bg-indigo-600', 'text-white');
                    btnBuy.classList.add('bg-white', 'border-2', 'border-indigo-600', 'text-indigo-700');
                }
            }

            // Attach click event listeners
            btnBuy.addEventListener('click', function() {
                setActive('buy');
            });

            btnRent.addEventListener('click', function() {
                setActive('rent');
            });

            // Initialize the correct active state on page load
            // (Buy section is visible by default, Rent is hidden)
            setActive('buy');
        });
    </script>

    <!-- tiny extra: if javascript disabled, show message (but we rely on js) -->
    <noscript class="container mx-auto text-center p-8 bg-yellow-100">Your browser does not support JavaScript. The interactive features (dropdown, buy/rent) require JavaScript.</noscript>
</body>
</html>