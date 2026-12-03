@extends('frontend.app')
@section('content')


<!-- team section -->
<section class="relative z-10 overflow-hidden bg-transparent py-28 lg:py-36">
    <!-- Background Glows -->
    <div class="pointer-events-none absolute -left-32 top-40 h-80 w-80 rounded-full bg-red-600/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-32 bottom-0 h-80 w-80 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>
    <div class="relative mx-auto container px-5 lg:px-8">
        <!-- SECTION HEADING -->
        <div class="animate__animated animate__fadeInUp mx-auto mb-14 max-w-3xl text-center">
            <div class="mb-4 flex items-center justify-center gap-3">
                <span class="h-[2px] w-9 bg-red-500"></span>
                <span class="text-lg font-semibold text-[#41BA7E]">Meet Our Experts</span>
                <span class="h-[2px] w-9 bg-[#41BA7E]"></span>
            </div>
            <h2 class="text-3xl font-bold text-white md:text-4xl lg:text-5xl">
               <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent" The Minds Behind >Codernetix</span>
            </h2>
            <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-gray-400">Our strength lies in our people. Together, we combine technical expertise, creativity, and collaboration to deliver meaningful digital experiences.</p>
        </div>
        <div class="grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-4">
            <!-- TEAM CARD 1 -->
            @foreach($team as $teamData)
            <article class="group animate__animated animate__fadeInUp overflow-hidden rounded-2xl border border-[#41BA7E]/30 bg-[#111111] transition-all duration-500 hover:-translate-y-2 hover:border-red-500 hover:shadow-[0_0_30px_rgba(239,68,68,0.22)]">
                <div class="relative h-72 overflow-hidden bg-[#181818]">
                    <img src="{{asset('images/team/'. $teamData->image )}}" alt="Team member 1" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110" loading="lazy">
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-transparent"></div>
                    <div class="absolute bottom-4 left-4 h-1 w-12 rounded-full bg-[#41BA7E] transition-all duration-500 group-hover:w-24 group-hover:bg-red-500"></div>
                </div>
                <div class="p-6 text-center">
                    <h3 class="text-xl font-bold text-white transition-colors duration-300 group-hover:text-[#41BA7E]">{{$teamData->name}}</h3>
                    <p class="mt-2 text-sm font-medium text-red-500">{{$teamData->designation}}</p>
                    <div class="mx-auto my-5 h-px w-14 bg-white/15"></div>
                    <div class="flex items-center justify-center gap-3">
                        <a href="https://github.com/" target="_blank" rel="noopener noreferrer" aria-label="GitHub" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-gray-300 transition-all duration-300 hover:-translate-y-1 hover:border-[#41BA7E] hover:bg-[#41BA7E] hover:text-black"><i class="bx bxl-github text-xl"></i></a>
                        <a href="https://facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-gray-300 transition-all duration-300 hover:-translate-y-1 hover:border-red-500 hover:bg-red-500 hover:text-white"><i class="bx bxl-facebook text-xl"></i></a>
                        <a href="https://linkedin.com/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-gray-300 transition-all duration-300 hover:-translate-y-1 hover:border-[#41BA7E] hover:bg-[#41BA7E] hover:text-black"><i class="bx bxl-linkedin text-xl"></i></a>
                        <a href="https://twitter.com/" target="_blank" rel="noopener noreferrer" aria-label="Twitter" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-gray-300 transition-all duration-300 hover:-translate-y-1 hover:border-red-500 hover:bg-red-500 hover:text-white"><i class="bx bxl-twitter text-xl"></i></a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>

@endsection
