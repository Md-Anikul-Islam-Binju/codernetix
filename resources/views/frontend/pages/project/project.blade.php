@extends('frontend.app')
@section('content')

<!-- project section -->
<section class="relative overflow-hidden z-10 bg-transparent py-28 lg:py-36">
    <div class="pointer-events-none absolute -left-32 top-20 h-80 w-80 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-32 bottom-0 h-80 w-80 rounded-full bg-red-600/10 blur-3xl"></div>
    <div class="relative mx-auto container px-5 lg:px-8">
        <div class="project-reveal mx-auto mb-14 max-w-7xl text-center opacity-0">
            <div class="mb-4 flex items-center justify-center gap-3">
                <span class="h-[2px] w-10 bg-red-500"></span>
                <span class="text-lg font-semibold text-[#41BA7E]">Our Projects</span>
                <span class="h-[2px] w-10 bg-[#41BA7E]"></span>
            </div>
            <h2 class="text-3xl font-bold leading-tight text-white md:text-4xl lg:text-5xl">
                <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">Our Successfully Completed Client Projects</span>
            </h2>
            <p class="mx-auto mt-6 text-base leading-7 text-gray-400">
                At Codernetix, we take pride in delivering innovative, reliable, and high-quality IT solutions. Each project reflects our commitment to excellence—transforming complex challenges into seamless, scalable systems that empower businesses, enhance efficiency, and fuel long-term success.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-7 md:grid-cols-2 lg:grid-cols-3">
            @foreach($project as $projectData)
                <article class="project-reveal flex h-full flex-col overflow-hidden rounded-2xl border border-white/10 bg-[#111111] opacity-0 transition-colors duration-300 hover:border-red-500/60">
                    <div class="project-door relative isolate m-4 h-60 shrink-0 cursor-pointer overflow-hidden rounded-xl bg-[#111111] [clip-path:inset(0_round_12px)] [mask-image:radial-gradient(white,black)] sm:h-64" role="button" tabindex="0" aria-expanded="false" aria-label="Open {{ $projectData->title }} project preview">
                        <img src="{{ asset('images/project/' . $projectData->image) }}" alt="{{ $projectData->title }}" class="absolute inset-0 h-full w-full rounded-xl object-cover" loading="lazy">
                        <div class="absolute inset-0 rounded-xl bg-black/20"></div>
                        <div class="project-door-left pointer-events-none absolute -inset-y-1 -left-1 z-20 w-[52%] bg-[#153D2B] transition-transform duration-700 ease-in-out"></div>
                        <div class="project-door-right pointer-events-none absolute -inset-y-1 -right-1 z-20 w-[52%] bg-[#153D2B] transition-transform duration-700 ease-in-out"></div>
                        <div class="project-door-title pointer-events-none absolute inset-0 z-30 flex flex-col items-center justify-center text-center transition-all duration-300">
                            <div class="mb-4 flex h-20 w-20 items-center justify-center rounded-full border border-[#41BA7E]/50 bg-black/30 text-[#41BA7E]">
                                <i class="bx bx-globe text-4xl"></i>
                            </div>
                            <h3 class="px-4 text-2xl font-bold bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">
                                {{ $projectData->title }}
                            </h3>
                        </div>
                    </div>
                    <div class="flex flex-1 flex-col px-5 pb-7 pt-2">
                        <a href="{{ $projectData->link }}" target="_blank" rel="noopener noreferrer" class="mb-4 text-xl font-bold text-white transition-colors duration-300 hover:text-[#41BA7E]">
                            {{ $projectData->title }}
                        </a>
                        <p class="text-sm leading-7 text-white">
                            {{ Str::limit(strip_tags($projectData->details), 250) }}
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- client section -->
<section id="clients" class="relative z-10 overflow-hidden bg-transparent py-20 lg:py-28">
    <div class="pointer-events-none absolute -left-24 top-0 h-72 w-72 rounded-full bg-red-600/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-24 bottom-0 h-72 w-72 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>
    <div class="relative mx-auto container px-5 lg:px-8">
        <div class="mx-auto mb-14 max-w-3xl text-center">
            <div class="mb-4 flex items-center justify-center gap-3">
                <span class="h-[2px] w-8 bg-red-500"></span>
                <span class="text-lg font-semibold text-[#41BA7E]">Our Clients</span>
                <span class="h-[2px] w-8 bg-[#41BA7E]"></span>
            </div>
            <h2 class="text-3xl font-bold leading-tight text-white md:text-4xl lg:text-5xl">
                <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent"> Your Future, Our Focus.</span>
            </h2>
            <p class="mx-auto mt-6 max-w-3xl text-base leading-8 text-gray-400">
                At Codernetix, we partner with businesses to understand their vision, audience, and unique strengths—crafting tailored digital solutions that drive growth and long-term success.
            </p>
        </div>
        <div id="clientSlider" class="group/slider relative overflow-hidden rounded-2xl border border-white/10 bg-[#0D0D0D]/80 py-8 backdrop-blur-sm">
            <div class="pointer-events-none absolute inset-y-0 left-0 z-20 w-12 bg-gradient-to-r from-[#0D0D0D] to-transparent sm:w-24"></div>
            <div class="pointer-events-none absolute inset-y-0 right-0 z-20 w-12 bg-gradient-to-l from-[#0D0D0D] to-transparent sm:w-24"></div>
            <div id="clientTrack" class="flex w-max items-stretch gap-6 will-change-transform">
                <div id="clientGroup" class="flex shrink-0 items-stretch gap-6">
                    @foreach($client as $clientData)
                        <div class="client-card group flex h-36 w-auto shrink-0 cursor-pointer flex-col items-center justify-center rounded-xl border border-white/10 bg-[#151515] p-6 transition-all duration-500 hover:-translate-y-1 hover:border-red-500 hover:shadow-[0_0_22px_rgba(65,186,126,0.25)] focus-visible:outline-2 focus-visible:outline-[#41BA7E]" role="button" tabindex="0" aria-label="Show DigitalCheap logo color" aria-pressed="false">
                            <img src="{{asset('images/client/'. $clientData->logo )}}" alt="DigitalCheap" class="client-logo h-16 w-full object-contain grayscale opacity-60 transition-all duration-500 group-hover:grayscale-0 group-hover:opacity-100 group-hover:scale-110 group-focus-visible:grayscale-0 group-focus-visible:opacity-100" loading="lazy">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="mt-8 flex items-center justify-center gap-2">
            <span class="h-2 w-2 rounded-full bg-[#41BA7E]"></span>
            <p class="text-center text-sm text-gray-500">
                Building long-term partnerships through technology and innovation.
            </p>
        </div>
    </div>
</section>

@endsection
