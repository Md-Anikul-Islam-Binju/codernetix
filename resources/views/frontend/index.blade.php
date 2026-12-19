@extends('frontend.app')
@section('content')
@include('frontend.slider')
<!-- about section -->
<section id="about" class="relative isolate overflow-hidden py-20 lg:py-28 z-10 bg-transparent">
    <div class="pointer-events-none absolute -left-40 top-10 h-[400px] w-[400px] rounded-full bg-red-600/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-40 bottom-0 h-[450px] w-[450px] rounded-full bg-[#41BA7E]/10 blur-3xl"></div>
    <div class="relative mx-auto container px-5 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-14 lg:grid-cols-12 lg:gap-16">
            <div class="about-image-reveal relative lg:col-span-6">
                <div class="group relative">
                    <div class="absolute -left-3 -top-3 h-24 w-24 rounded-tl-3xl border-l-2 border-t-2 border-[#41BA7E]"></div>
                    <div class="absolute -bottom-3 -right-3 h-24 w-24 rounded-br-3xl border-b-2 border-r-2 border-red-500"></div>
                    <div class="relative overflow-hidden rounded-2xl border border-white/10 bg-[#111111]">
                        <img src="{{URL::to('frontend/image/aboutus.jpeg')}}" alt="Codernetix professional technology workspace" class="h-[420px] w-full object-cover transition-transform duration-700 group-hover:scale-105 sm:h-[500px]" loading="lazy">
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                    </div>
                    <div class="absolute -right-2 top-8 rounded-xl border border-[#41BA7E]/40 bg-[#101010]/95 px-5 py-4 shadow-xl backdrop-blur-md sm:-right-5">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-[#41BA7E]/15 text-[#41BA7E]">
                                <i class="bx bx-code-alt text-2xl"></i>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-white">
                                    Innovation
                                </p>
                                <p class="text-xs text-gray-400">
                                    Built for Codernetix
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="about-content-reveal lg:col-span-6">
                <!-- Label -->
                <div class="mb-5 flex items-center gap-3">
                    <span class="h-[2px] w-10 bg-red-500"></span>
                    <span class="text-sm font-bold uppercase tracking-[0.2em] text-[#41BA7E]">
                        Who We Are
                    </span>
                </div>
                <a href="{{route('about')}}" class="max-w-2xl text-3xl font-extrabold leading-[1.2] tracking-tight text-white sm:text-4xl lg:text-[44px]">

                    <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">
                         Turning Great Ideas Into Digital Impact
                    </span>
                    <span class="text-red-500">.</span>
                </a>
                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="flex items-center gap-3">
                        <i class="bx bx-check-circle text-2xl text-[#41BA7E]"></i>
                        <span class="text-base font-semibold text-gray-200">Innovative Solutions</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="bx bx-check-circle text-2xl text-red-500"></i>
                        <span class="text-base font-semibold text-gray-200">Client-Centered Approach</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="bx bx-check-circle text-2xl text-red-500"></i>
                        <span class="text-base font-semibold text-gray-200">Scalable and Secure</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="bx bx-check-circle text-2xl text-[#41BA7E]"></i>
                        <span class="text-base font-semibold text-gray-200">Expert Team</span>
                    </div>
                </div>
                <p class="mt-4 text-base leading-8 text-gray-400">
                    At <span class="font-semibold text-[#41BA7E]">Codernetix</span>,we transform ambitious ideas into reliable, scalable, and user-focused software solutions. From web applications to mobile platforms and intelligent business systems, we simplify complex processes, solve real challenges, and help businesses grow with confidence.
                </p>
                <div class="my-9 h-px w-full bg-gradient-to-r from-red-500/50 via-[#41BA7E]/40 to-transparent"></div>
                <div class="grid grid-cols-3 gap-2 sm:gap-4">
                    <!-- Founded -->
                    <div class="group rounded-xl border border-white/10 bg-[#111111] p-3 text-center transition-all duration-300 hover:-translate-y-1 hover:border-[#41BA7E]/70 sm:p-5">
                        <h3 class="text-2xl font-extrabold text-white sm:text-3xl">
                            2023
                        </h3>
                        <p class="mt-2 text-xs font-medium text-gray-400 hover:text-[#41BA7E] sm:text-sm">
                            Founded
                        </p>
                    </div>
                    <!-- Satisfaction -->
                    <div class="group rounded-xl border border-white/10 bg-[#111111] p-3 text-center transition-all duration-300 hover:-translate-y-1 hover:border-red-500 sm:p-5">
                        <h3 class="text-2xl font-extrabold text-white sm:text-3xl">
                            99.9<span class="text-red-500">%</span>
                        </h3>
                        <p class="mt-2 text-xs font-medium text-gray-400 hover:text-red-500 sm:text-sm">
                            Satisfaction
                        </p>
                    </div>
                    <!-- Rating -->
                    <div class="group rounded-xl border border-white/10 bg-[#111111] p-3 text-center transition-all duration-300 hover:-translate-y-1 hover:border-[#41BA7E]/70 sm:p-5">
                        <h3 class="text-2xl font-extrabold text-white sm:text-3xl">
                            4.5<span class="text-[#41BA7E]">/5</span>
                        </h3>
                        <p class="mt-2 text-xs font-medium text-gray-400 hover:text-[#41BA7E] sm:text-sm">
                            Client Rating
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- service section -->
<section id="services" class="relative overflow-hidden z-10 bg-transparent py-20 lg:py-28">
    <div class="pointer-events-none absolute -left-28 top-1/3 h-72 w-72 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-28 bottom-0 h-72 w-72 rounded-full bg-red-600/10 blur-3xl"></div>
    <div class="relative mx-auto container px-5 lg:px-8">
        <div class="mx-auto mb-14 max-w-7xl text-center">
            <div class="mb-4 flex items-center justify-center gap-3">
                <span class="h-[2px] w-10 bg-red-500"></span>
                <span class="text-lg font-semibold text-[#41BA7E]">Our Services</span>
                <span class="h-[2px] w-10 bg-[#41BA7E]"></span>
            </div>
            <h2 class="text-3xl font-bold leading-tight text-white md:text-4xl lg:text-5xl">
                <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">Codernetix  offers a full range of IT</span>
            </h2>
            <p class="mx-auto mt-6 text-base leading-7 text-gray-400">
                At Codernetix, we provide a complete range of IT solutions that empower businesses to grow, optimize operations, and innovate with confidence. From custom software to advanced digital systems, our services are tailored to your unique needs—delivering maximum value and long-term success.
            </p>
        </div>
        <!-- Services Grid -->
        <div class="grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($service as $serviceData)
            <div class="service-flip group h-[360px] cursor-pointer outline-none [perspective:1200px]" role="button" tabindex="0" aria-label="Flip Custom Software service card" aria-pressed="false">
                <div class="service-flip-inner relative h-full w-full transition-transform duration-700 [transform-style:preserve-3d]">
                    <!-- FRONT -->
                    <div class="absolute inset-0 flex flex-col items-center justify-center overflow-hidden rounded-2xl border border-[#41BA7E]/30 bg-[#111111] p-6 text-center [backface-visibility:hidden]">
                        <div class="mb-7 flex h-36 w-36 items-center justify-center rounded-2xl bg-[#41BA7E]/10 p-4">
                            <img src="{{asset('images/service/'. $serviceData->image )}}" alt="Custom software development" class="h-full w-full object-contain" loading="lazy">
                        </div>
                        <h3 class="text-xl font-bold leading-7 text-white">
                            {{$serviceData->title}}
                        </h3>
                        <p class="mt-5 flex items-center gap-2 text-sm font-medium text-gray-400">
                            <i class="bx bx-refresh text-xl text-[#41BA7E]"></i>
                            Touch to Explore
                        </p>
                    </div>

                    <!-- BACK -->
                    <div class="absolute inset-0 flex flex-col items-center justify-center rounded-2xl border border-red-500 bg-[#10241B] p-7 text-center [backface-visibility:hidden] [transform:rotateY(180deg)]">
                        <div class="mb-5 flex h-20 w-20 items-center justify-center rounded-full bg-[#41BA7E]/20">
                            <i class="bx bx-code-alt text-4xl text-[#41BA7E]"></i>
                        </div>
                        <h3 class="mb-4 text-xl font-bold text-white">
                            {{$serviceData->title}}
                        </h3>
                        <p class="text-sm leading-7 text-gray-300">
                            {!! $serviceData->details !!}
                        </p>
                        <a href="{{route('service')}}" class="mt-7 inline-flex items-center gap-2 rounded-full bg-[#41BA7E] px-6 py-3 text-sm font-semibold text-black transition-all duration-300 hover:bg-red-600 hover:text-white">
                            Learn More
                            <i class="bx bx-right-arrow-alt text-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- project section -->
<section class="relative overflow-hidden z-10 bg-transparent py-20 lg:py-28">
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

<!-- technology section -->
<section class="relative overflow-hidden z-10 bg-transparent py-20 lg:py-28">
    <!-- Background Glow -->
    <div class="pointer-events-none absolute -left-20 top-10 h-72 w-72 rounded-full bg-red-600/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-20 bottom-10 h-72 w-72 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>

    <div class="mx-auto container px-5 lg:px-8">
        <!-- Heading -->
        <div class="mx-auto mb-14 max-w-3xl text-center">
            <div class="mb-4 flex items-center justify-center gap-3">
                <span class="h-[2px] w-10 bg-red-500"></span>
                <span class="text-lg font-semibold text-[#41BA7E]">Technology</span>
                <span class="h-[2px] w-10 bg-[#41BA7E]"></span>
            </div>
            <h2 class="text-3xl font-bold leading-tight text-white md:text-4xl lg:text-5xl">
                 <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">Technology We Use</span>
            </h2>
            <p class="mt-5 text-base leading-8 text-gray-400">
                At Codernetix, we leverage modern technologies to deliver secure, scalable and high-performance digital solutions.
            </p>
        </div>
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:gap-5 xl:grid-cols-6">
            @foreach($technology as $technologyData)
            <div class="group  rounded-2xl border-2 border-t-red-500 border-r-red-500 border-b-[#41BA7E] border-l-[#41BA7E] bg-[#111111] p-5 text-center shadow-[0_0_12px_rgba(65,186,126,0.15)] transition-all duration-500 ease-in-out hover:-translate-y-2 hover:shadow-[8px_-8px_25px_rgba(239,68,68,0.3),-8px_8px_25px_rgba(65,186,126,0.3)]">
                <div class="mb-5 flex items-center justify-center">
                    <img src="{{asset('images/technology/'. $technologyData->logo )}}" alt="PHP" class="h-20 w-20 object-contain transition-transform duration-500 group-hover:scale-110">
                </div>
                <h3 class="text-lg font-semibold text-[#41BA7E] transition-colors duration-300 group-hover:text-red-500">
                    {{$technologyData->name}}
                </h3>
            </div>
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
