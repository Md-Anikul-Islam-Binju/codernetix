@extends('frontend.app')
@section('content')

    <!-- 404 Section -->
    <section class="relative z-10 flex min-h-[calc(100vh-50px)] items-center justify-center overflow-hidden bg-transparent px-5 py-16">

        <!-- Animated Background -->
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute -left-20 top-20 h-64 w-64 animate-pulse rounded-full bg-green-400/10 blur-3xl"></div>
            <div class="absolute -right-20 bottom-10 h-72 w-72 animate-pulse rounded-full bg-red-500/10 blur-3xl"></div>
            <div class="absolute left-1/4 top-1/4 h-3 w-3 animate-ping rounded-full bg-green-400"></div>
            <div class="absolute right-1/4 top-1/3 h-2 w-2 animate-ping rounded-full bg-red-500"></div>
            <div class="absolute bottom-1/4 left-1/3 h-2 w-2 animate-pulse rounded-full bg-green-400"></div>
        </div>

        <!-- Main Content -->
        <div class="relative mx-auto w-full max-w-2xl text-center">

            <!-- Error Badge -->
            <div class="mb-5 inline-flex animate__animated animate__fadeInDown items-center gap-2 rounded-full border border-green-400/30 bg-green-400/10 px-5 py-2 text-sm font-semibold text-green-400">
            <span class="relative flex h-2 w-2">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-green-400 opacity-75"></span>
                <span class="relative inline-flex h-2 w-2 rounded-full bg-green-400"></span>
            </span>
                ERROR 404 - PAGE NOT FOUND
            </div>

            <!-- Animated 404 -->
            <h1 class="mb-4 text-9xl font-extrabold leading-none sm:text-[12rem] md:text-[14rem]">
                <span class="inline-block animate__animated animate__backInLeft text-red-500">4</span><span class="inline-block animate__animated animate__backInUp animate__delay-1s bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">0</span><span class="inline-block animate__animated animate__backInRight text-green-400">4</span>
            </h1>

            <!-- Heading -->
            <h2 class="mb-4 animate__animated animate__fadeInUp animate__delay-1s bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-3xl font-bold text-transparent sm:text-4xl">
                Oops! Page Not Found
            </h2>

            <!-- Description -->
            <p class="mx-auto mb-8 max-w-lg animate__animated animate__fadeInUp animate__delay-1s text-sm leading-7 text-gray-400 sm:text-base">
                Sorry, the page you are looking for doesn't exist or may have been moved. Don't worry, let's get you back on track!
            </p>

            <!-- Action Buttons -->
            <div class="flex animate__animated animate__fadeInUp animate__delay-2s flex-wrap items-center justify-center gap-4">

                <!-- Home Button -->
                <a href="{{ url('/') }}" class="group inline-flex items-center gap-2 rounded-full bg-green-400 px-8 py-3.5 font-bold text-black shadow-lg shadow-green-400/20 transition-all duration-300 hover:-translate-y-1 hover:bg-red-500 hover:text-white hover:shadow-red-500/30">
                    <i class="bx bx-home-alt text-xl transition-transform duration-300 group-hover:-translate-x-1"></i>
                    Back to Home
                </a>

                <!-- Go Back Button -->
                <button type="button" onclick="history.back()" class="group inline-flex items-center gap-2 rounded-full border border-white/20 px-8 py-3.5 font-bold text-white transition-all duration-300 hover:-translate-y-1 hover:border-green-400 hover:bg-green-400/10 hover:text-green-400">
                    <i class="bx bx-arrow-back text-xl transition-transform duration-300 group-hover:-translate-x-1"></i>
                    Go Back
                </button>

            </div>

            <!-- Bottom Branding -->
            <div class="mt-12 animate__animated animate__fadeInUp animate__delay-2s">
                <div class="mx-auto mb-4 h-px w-20 bg-gradient-to-r from-transparent via-green-400 to-transparent"></div>
                <p class="text-xs uppercase tracking-widest text-gray-500">Lost? Let's find your way home.</p>
                <p class="mt-2 text-lg font-bold text-gray-400"><span class="text-green-400">Coder</span><span class="mx-0 inline-block align-middle text-xs text-red-500 animate__animated animate__pulse animate__infinite">&#127760;&#65038;</span><span class="text-green-400">ix</span></p>
            </div>

        </div>
    </section>
@endsection
