@php
    $slider = DB::table('sliders')->where('status',1)->get();
@endphp

<section id="home" class="relative h-[650px] min-h-[550px] overflow-hidden bg-black md:h-[700px] lg:h-[680px]">
    <!-- SLIDER WRAPPER -->
    <div id="heroSlider" class="relative h-full w-full">
        @foreach($slider as $sliderData)
        <div class="hero-slide absolute inset-0 z-10 opacity-100 transition-opacity duration-1000 ease-in-out" aria-hidden="false">
            <div class="absolute inset-0">
                <img src="{{asset('images/slider/'. $sliderData->image )}}" alt="Cloud computing and smart technology" class="h-full w-full object-cover" fetchpriority="high">
                <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/65 to-black/90"></div>
                <div class="absolute -left-32 top-20 h-96 w-96 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>
            </div>
            <!-- Content -->
            <div class="relative z-10 mx-auto flex h-full container items-center px-5 pt-20 lg:px-8">
                <div class="grid w-full grid-cols-1 items-center gap-10 lg:grid-cols-12">
                    <div class="hidden lg:col-span-5 lg:block"></div>
                    <div class="text-center lg:col-span-7 lg:text-right">
                        <div class="hero-animate">
                            <p class="mb-6 text-xl font-bold bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent md:text-2xl">
                                Welcome To CoderNetix
                            </p>
                            <h1 class="text-4xl font-extrabold leading-tight text-white md:text-5xl lg:text-6xl">
                                <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">
                                   {{$sliderData->title}}
                                </span>
                            </h1>
                            <div style="color: #ffffff !important;" class="mx-auto mt-8 max-w-2xl text-base leading-8 lg:ml-auto lg:mr-0 custom-slider-text">
                                {!! $sliderData->details !!}
                            </div>

                            <!-- Buttons -->
                            <div class="mt-8 flex flex-wrap items-center justify-center gap-4 lg:justify-end">
                                <a href="https://wa.me/8801905256528" class="inline-flex min-w-[180px] items-center justify-center rounded-full border border-red-500 bg-black/40 px-7 py-4 font-bold text-red-500 transition-all duration-300 hover:-translate-y-1 hover:bg-red-500 hover:text-black">
                                    <i class="bx bxl-whatsapp text-xl"></i>
                                    WhatsApp
                                </a>
                                <a href="{{route('about')}}" class="inline-flex min-w-[180px] items-center justify-center rounded-full bg-[#41BA7E] px-7 py-4 font-bold text-black transition-all duration-300 hover:-translate-y-1 hover:bg-red-500 hover:text-white">
                                    Learn More
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
        <div class="absolute bottom-6 left-5 right-5 z-30 flex items-center justify-between gap-4 lg:bottom-8 lg:left-10 lg:right-auto lg:justify-start">
            <button id="heroPrev" type="button" aria-label="Previous slide" class="flex h-11 w-11 items-center justify-center rounded-full border border-red-500/50 bg-red-500 text-black transition-all duration-300 hover:-translate-y-1 hover:bg-[#41BA7E] hover:text-white lg:h-14 lg:w-14">
                <i class="bx bx-left-arrow-alt text-2xl lg:text-3xl"></i>
            </button>
            <button id="heroNext" type="button" aria-label="Next slide" class="flex h-11 w-11 items-center justify-center rounded-full border border-[#41BA7E]/50 bg-[#41BA7E] text-black transition-all duration-300 hover:-translate-y-1 hover:bg-red-500 hover:text-white lg:h-14 lg:w-14">
                <i class="bx bx-right-arrow-alt text-2xl lg:text-3xl"></i>
            </button>
        </div>
    </div>
</section>
