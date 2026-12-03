@extends('frontend.app')
@section('content')

    <section class="relative z-10 overflow-hidden bg-transparent py-28 lg:py-36">
        <div class="pointer-events-none absolute -left-40 top-20 h-80 w-80 rounded-full bg-red-600/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-40 bottom-20 h-80 w-80 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>
        <div class="relative mx-auto max-w-7xl px-5 lg:px-8">
            <div class="animate__animated animate__fadeInUp mx-auto mb-16 max-w-4xl text-center">
                <div class="mb-4 flex items-center justify-center gap-3">
                    <span class="h-[2px] w-9 bg-red-500"></span>
                    <span class="text-lg font-semibold text-[#41BA7E]">Our Services</span>
                    <span class="h-[2px] w-9 bg-[#41BA7E]"></span>
                </div>
                <h2 class="text-3xl font-bold leading-tight text-white md:text-4xl lg:text-5xl">
                    <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">Innovative Solutions for Digital Growth</span>
                </h2>
                <p class="mx-auto mt-6 max-w-3xl text-base leading-8 text-gray-400">At Codernetix, we deliver modern, scalable, and secure IT solutions that help businesses streamline operations, enhance user experiences, and accelerate digital transformation.</p>
            </div>
            <div class="grid grid-cols-1 items-center gap-10 py-12 lg:grid-cols-2 lg:gap-16">
                <div class="animate__animated animate__fadeInRight lg:order-2">
                    <div class="group relative mx-auto max-w-xl">
                        <div class="absolute inset-0 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>
                        <img src="{{URL::to('frontend/image/sv-1.png')}}" alt="Custom software and AI development" class="relative z-10 h-auto w-full object-contain transition-transform duration-700 group-hover:scale-105" loading="lazy">
                    </div>
                </div>
                <div class="animate__animated animate__fadeInLeft lg:order-1">
                    <div class="mb-5 flex items-center gap-3">
                        <span class="text-sm font-bold text-red-500">01</span>
                        <span class="h-px w-12 bg-[#41BA7E]"></span>
                        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[#41BA7E]">Intelligent Solutions</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white md:text-3xl lg:text-4xl">
                        <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">Custom Software & AI/ML Solutions</span>
                    </h3>
                    <p class="mt-6 text-base leading-8 text-gray-400">We develop custom software applications and intelligent AI-powered solutions tailored to your specific business needs. Our solutions help automate workflows, improve operational efficiency, and support smarter decision-making through modern technology and scalable architecture.</p>
                    <div class="mt-7 space-y-3">
                        <div class="flex items-center gap-3">
                            <i class="bx bx-check-circle text-xl text-[#41BA7E]"></i>
                            <span class="text-sm text-gray-300">Enterprise Software Development</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="bx bx-check-circle text-xl text-red-500"></i>
                            <span class="text-sm text-gray-300">AI & Machine Learning Integration</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="bx bx-check-circle text-xl text-[#41BA7E]"></i>
                            <span class="text-sm text-gray-300">Business Process Automation</span>
                        </div>
                    </div>
                    <a href="{{ route('contact') }}" class="group mt-8 inline-flex items-center gap-2 text-sm font-semibold text-[#41BA7E] transition-colors duration-300 hover:text-red-500">
                        Discuss Your Project
                        <i class="bx bx-right-arrow-alt text-xl transition-transform duration-300 group-hover:translate-x-1"></i>
                    </a>
                </div>
            </div>
            <div class="h-px w-full bg-gradient-to-r from-transparent via-[#41BA7E]/40 to-transparent"></div>
            <div class="grid grid-cols-1 items-center gap-10 py-12 lg:grid-cols-2 lg:gap-16">
                <div class="animate__animated animate__fadeInLeft">
                    <div class="group relative mx-auto max-w-xl">
                        <div class="absolute inset-0 rounded-full bg-red-600/10 blur-3xl"></div>
                        <img src="{{URL::to('frontend/image/sv-2.png')}}" alt="Web application development" class="relative z-10 h-auto w-full object-contain transition-transform duration-700 group-hover:scale-105" loading="lazy">
                    </div>
                </div>
                <div class="animate__animated animate__fadeInRight">
                    <div class="mb-5 flex items-center gap-3">
                        <span class="text-sm font-bold text-red-500">02</span>
                        <span class="h-px w-12 bg-[#41BA7E]"></span>
                        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[#41BA7E]">Modern Web Solutions</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white md:text-3xl lg:text-4xl">

                        <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">Web Application Development</span>
                    </h3>
                    <p class="mt-6 text-base leading-8 text-gray-400">We build responsive, secure, and high-performance websites and web applications that deliver seamless digital experiences. From business management platforms and e-commerce systems to complex enterprise applications, our development approach focuses on performance, usability, and long-term scalability.</p>
                    <div class="mt-7 space-y-3">
                        <div class="flex items-center gap-3">
                            <i class="bx bx-check-circle text-xl text-[#41BA7E]"></i>
                            <span class="text-sm text-gray-300">Custom Web Applications</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="bx bx-check-circle text-xl text-red-500"></i>
                            <span class="text-sm text-gray-300">E-commerce & Business Platforms</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="bx bx-check-circle text-xl text-[#41BA7E]"></i>
                            <span class="text-sm text-gray-300">API Development & Integration</span>
                        </div>
                    </div>
                    <a href="{{ route('contact') }}" class="group mt-8 inline-flex items-center gap-2 text-sm font-semibold text-[#41BA7E] transition-colors duration-300 hover:text-red-500">
                        Discuss Your Project
                        <i class="bx bx-right-arrow-alt text-xl transition-transform duration-300 group-hover:translate-x-1"></i>
                    </a>
                </div>
            </div>
            <div class="h-px w-full bg-gradient-to-r from-transparent via-red-500/40 to-transparent"></div>
            <div class="grid grid-cols-1 items-center gap-10 py-12 lg:grid-cols-2 lg:gap-16">
                <div class="animate__animated animate__fadeInRight lg:order-2">
                    <div class="group relative mx-auto max-w-xl">
                        <div class="absolute inset-0 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>
                        <img src="{{URL::to('frontend/image/sv-3.png')}}" alt="Mobile application development" class="relative z-10 h-auto w-full object-contain transition-transform duration-700 group-hover:scale-105" loading="lazy">
                    </div>
                </div>
                <div class="animate__animated animate__fadeInLeft lg:order-1">
                    <div class="mb-5 flex items-center gap-3">
                        <span class="text-sm font-bold text-red-500">03</span>
                        <span class="h-px w-12 bg-[#41BA7E]"></span>
                        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[#41BA7E]">Mobile Innovation</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white md:text-3xl lg:text-4xl">
                        <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">Mobile Application Development</span>
                    </h3>
                    <p class="mt-6 text-base leading-8 text-gray-400">We design and develop modern mobile applications that connect businesses with their customers through intuitive and engaging experiences. Our mobile development services focus on responsive interfaces, optimized performance, reliable functionality, and scalable solutions for Android and iOS platforms.</p>
                    <div class="mt-7 space-y-3">
                        <div class="flex items-center gap-3">
                            <i class="bx bx-check-circle text-xl text-[#41BA7E]"></i>
                            <span class="text-sm text-gray-300">Android & iOS Applications</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="bx bx-check-circle text-xl text-red-500"></i>
                            <span class="text-sm text-gray-300">Cross-Platform Development</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="bx bx-check-circle text-xl text-[#41BA7E]"></i>
                            <span class="text-sm text-gray-300">Mobile UI/UX & API Integration</span>
                        </div>
                    </div>
                    <a href="{{ route('contact') }}" class="group mt-8 inline-flex items-center gap-2 text-sm font-semibold text-[#41BA7E] transition-colors duration-300 hover:text-red-500">
                        Discuss Your Project
                        <i class="bx bx-right-arrow-alt text-xl transition-transform duration-300 group-hover:translate-x-1"></i>
                    </a>
                </div>
            </div>
            <div class="h-px w-full bg-gradient-to-r from-transparent via-[#41BA7E]/40 to-transparent"></div>
            <div class="grid grid-cols-1 items-center gap-10 py-12 lg:grid-cols-2 lg:gap-16">
                <div class="animate__animated animate__fadeInLeft">
                    <div class="group relative mx-auto max-w-xl">
                        <div class="absolute inset-0 rounded-full bg-red-600/10 blur-3xl"></div>
                        <img src="{{URL::to('frontend/image/sv-4.png')}}" alt="Cloud and hardware migration" class="relative z-10 h-auto w-full object-contain transition-transform duration-700 group-hover:scale-105" loading="lazy">
                    </div>
                </div>
                <div class="animate__animated animate__fadeInRight">
                    <div class="mb-5 flex items-center gap-3">
                        <span class="text-sm font-bold text-red-500">04</span>
                        <span class="h-px w-12 bg-[#41BA7E]"></span>
                        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[#41BA7E]">Infrastructure Solutions</span>
                    </div>
                    <h3 class="text-2xl font-bold text-white md:text-3xl lg:text-4xl">

                        <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">Cloud & Hardware Migration</span>
                    </h3>
                    <p class="mt-6 text-base leading-8 text-gray-400">We help businesses modernize their IT infrastructure through secure cloud migration, server configuration, and infrastructure optimization. Our solutions focus on improving accessibility, security, scalability, and operational reliability while ensuring a smooth transition to modern technology environments.</p>
                    <div class="mt-7 space-y-3">
                        <div class="flex items-center gap-3">
                            <i class="bx bx-check-circle text-xl text-[#41BA7E]"></i>
                            <span class="text-sm text-gray-300">Cloud & Server Migration</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="bx bx-check-circle text-xl text-red-500"></i>
                            <span class="text-sm text-gray-300">Hosting & Infrastructure Setup</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="bx bx-check-circle text-xl text-[#41BA7E]"></i>
                            <span class="text-sm text-gray-300">Performance & Security Optimization</span>
                        </div>
                    </div>
                    <a href="{{ route('contact') }}" class="group mt-8 inline-flex items-center gap-2 text-sm font-semibold text-[#41BA7E] transition-colors duration-300 hover:text-red-500">
                        Discuss Your Project
                        <i class="bx bx-right-arrow-alt text-xl transition-transform duration-300 group-hover:translate-x-1"></i>
                    </a>
                </div>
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


@endsection
