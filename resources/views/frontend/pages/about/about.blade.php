@extends('frontend.app')
@section('content')

    <section class="relative isolate overflow-hidden py-28 lg:py-36 z-10 bg-transparent">
        <div class="pointer-events-none absolute -left-40 top-10 h-[400px] w-[400px] rounded-full bg-red-600/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-40 bottom-0 h-[450px] w-[450px] rounded-full bg-[#41BA7E]/10 blur-3xl"></div>
        <div class="relative mx-auto container px-5 lg:px-8">
            <div class="animate__animated animate__fadeInUp animate__slow mx-auto mb-16 max-w-7xl text-center">
                <div class="mb-4 flex items-center justify-center gap-3">
                    <span class="h-[2px] w-9 bg-red-500"></span>
                    <span class="text-lg font-semibold text-[#41BA7E]">Our mission</span>
                    <span class="h-[2px] w-9 bg-[#41BA7E]"></span>
                </div>
                <h2 class="text-3xl font-bold leading-tight text-white md:text-4xl lg:text-5xl">
                     <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">About Us</span>
                </h2>
                <p class="mx-auto mt-6 text-base leading-8 text-gray-400">
                    At Codernetix, our web application development process is designed to be efficient, streamlined, and environmentally conscious. We focus on minimizing waste and optimizing resources to ensure a sustainable and high-quality development cycle.
                </p>
            </div>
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
        </div>
    </section>


    <section class="relative z-10 overflow-hidden bg-transparent py-20 lg:py-28">
        <div class="pointer-events-none absolute -left-32 top-20 h-80 w-80 rounded-full bg-red-600/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-32 bottom-0 h-80 w-80 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>
        <div class="relative mx-auto container px-5 lg:px-8">
            <div class="animate__animated animate__fadeInUp animate__slow mx-auto mb-16 max-w-7xl text-center">
                <div class="mb-4 flex items-center justify-center gap-3">
                    <span class="h-[2px] w-9 bg-red-500"></span>
                    <span class="text-lg font-semibold text-[#41BA7E]">Our Workflow</span>
                    <span class="h-[2px] w-9 bg-[#41BA7E]"></span>
                </div>
                <h2 class="text-3xl font-bold leading-tight text-white md:text-4xl lg:text-5xl">
                     <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">Development Workflow</span>
                </h2>
                <p class="mx-auto mt-6 text-base leading-8 text-gray-400">
                    At Codernetix, our web application development process is designed to be efficient, streamlined, and environmentally conscious. We focus on minimizing waste and optimizing resources to ensure a sustainable and high-quality development cycle.
                </p>
            </div>
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:gap-x-16 lg:items-stretch">
                <div class="animate__animated animate__fadeInLeft animate__slow lg:col-span-6 lg:col-start-1 lg:row-start-1">
                    <div class="mb-4 flex items-center gap-3">
                        <span class="h-[2px] w-10 bg-red-500"></span>
                        <span class="text-sm font-semibold uppercase tracking-[0.2em] text-[#41BA7E]">How We Work</span>
                    </div>
                    <h3 class="text-3xl font-bold text-white md:text-4xl">
                         <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">Our Development Process</span>
                    </h3>
                </div>
                <div class="animate__animated animate__fadeInLeft animate__slow flex flex-col gap-4 lg:col-span-6 lg:col-start-1 lg:row-start-2">
                    <div class="group flex flex-1 items-start gap-4 rounded-xl border border-white/10 bg-[#111111] p-5 transition-all duration-300 hover:-translate-y-1 hover:border-[#41BA7E]/60 hover:shadow-[0_0_20px_rgba(65,186,126,0.12)]">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#41BA7E]/10 text-[#41BA7E]">
                            <i class="bx bx-search-alt text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="mb-2 text-lg font-semibold text-white transition-colors duration-300 group-hover:text-[#41BA7E]">
                                01. Planning & Requirement Analysis
                            </h4>
                            <p class="text-sm leading-7 text-gray-400">
                                We understand business needs, gather requirements, analyze feasibility, and define clear project objectives.
                            </p>
                        </div>
                    </div>
                    <div class="group flex flex-1 items-start gap-4 rounded-xl border border-white/10 bg-[#111111] p-5 transition-all duration-300 hover:-translate-y-1 hover:border-red-500/60 hover:shadow-[0_0_20px_rgba(239,68,68,0.12)]">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-red-500/10 text-red-500">
                            <i class="bx bx-layer text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="mb-2 text-lg font-semibold text-white transition-colors duration-300 group-hover:text-red-500">
                                02. Design & Development
                            </h4>
                            <p class="text-sm leading-7 text-gray-400">
                                Our team creates intuitive designs and builds scalable solutions using modern technologies and sprint-based development.
                            </p>
                        </div>
                    </div>
                    <div class="group flex flex-1 items-start gap-4 rounded-xl border border-white/10 bg-[#111111] p-5 transition-all duration-300 hover:-translate-y-1 hover:border-[#41BA7E]/60 hover:shadow-[0_0_20px_rgba(65,186,126,0.12)]">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#41BA7E]/10 text-[#41BA7E]">
                            <i class="bx bx-check-shield text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="mb-2 text-lg font-semibold text-white transition-colors duration-300 group-hover:text-[#41BA7E]">
                                03. Testing & Quality Assurance
                            </h4>
                            <p class="text-sm leading-7 text-gray-400">
                                We perform comprehensive testing, system integration, and quality checks to ensure reliable performance.
                            </p>
                        </div>
                    </div>
                    <div class="group flex flex-1 items-start gap-4 rounded-xl border border-white/10 bg-[#111111] p-5 transition-all duration-300 hover:-translate-y-1 hover:border-red-500/60 hover:shadow-[0_0_20px_rgba(239,68,68,0.12)]">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-red-500/10 text-red-500">
                            <i class="bx bx-rocket text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="mb-2 text-lg font-semibold text-white transition-colors duration-300 group-hover:text-red-500">
                                04. Deployment & Maintenance
                            </h4>
                            <p class="text-sm leading-7 text-gray-400">
                                We deploy the solution, monitor performance, and provide ongoing maintenance and improvements.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="animate__animated animate__fadeInRight animate__slow animate__delay-1s relative min-h-0 lg:col-span-6 lg:col-start-7 lg:row-start-2">
                    <div class="pointer-events-none absolute inset-0 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>
                    <div class="group relative flex items-center justify-center overflow-hidden rounded-3xl border border-[#41BA7E]/30 bg-[#101010] p-5 lg:absolute lg:inset-0 shadow-[0_0_35px_rgba(65,186,126,0.08)] transition-all duration-500 hover:border-red-500/60 hover:shadow-[0_0_35px_rgba(239,68,68,0.14)]">
                        <div class="pointer-events-none absolute left-0 top-0 h-20 w-20 rounded-tl-3xl border-l-2 border-t-2 border-[#41BA7E]"></div>
                        <div class="pointer-events-none absolute bottom-0 right-0 h-20 w-20 rounded-br-3xl border-b-2 border-r-2 border-red-500"></div>
                        <img src="{{URL::to('frontend/image/workflowup.png')}}" alt="Codernetix development workflow diagram" class="relative z-10 block h-auto w-full lg:h-full lg:min-h-0 rounded-xl object-contain transition-transform duration-700 group-hover:scale-105" loading="lazy">
                    </div>
                </div>
                <div class="flex items-center justify-center gap-3 lg:col-span-6 lg:col-start-7 lg:row-start-3">
                    <span class="h-2 w-2 shrink-0 rounded-full bg-[#41BA7E]"></span>
                    <p class="text-center text-sm text-gray-400">
                        From Concept to Successful Delivery
                    </p>
                    <span class="h-2 w-2 shrink-0 rounded-full bg-red-500"></span>
                </div>
                <div class="animate__animated animate__fadeInUp mt-2 lg:col-span-6 lg:col-start-1 lg:row-start-3">
                    <a href="{{ route('contact') }}" class="group inline-flex items-center gap-3 rounded-full bg-[#41BA7E] px-7 py-3.5 font-bold text-black transition-all duration-300 hover:-translate-y-1 hover:bg-red-600 hover:text-white hover:shadow-[0_0_24px_rgba(239,68,68,0.3)]">
                        Start Your Project
                        <i class="bx bx-right-arrow-alt text-xl transition-transform duration-300 group-hover:translate-x-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection
