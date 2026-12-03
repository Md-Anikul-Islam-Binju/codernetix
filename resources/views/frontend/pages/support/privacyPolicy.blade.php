@extends('frontend.app')
@section('content')
    <section class="relative isolate z-10 overflow-hidden bg-transparent py-28 lg:py-36">
        <div class="pointer-events-none absolute -left-32 top-20 h-80 w-80 rounded-full bg-red-600/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-32 bottom-20 h-80 w-80 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>
        <div class="relative mx-auto container px-5 lg:px-8">
            <div class="animate__animated animate__fadeInUp mx-auto mb-14 max-w-3xl text-center">
                <div class="mb-4 flex items-center justify-center gap-3">
                    <span class="h-[2px] w-9 bg-red-500"></span>
                    <span class="text-lg font-semibold text-[#41BA7E]">Your Privacy Matters</span>
                    <span class="h-[2px] w-9 bg-[#41BA7E]"></span>
                </div>
                <h1 class="text-3xl font-bold leading-tight text-white md:text-4xl lg:text-5xl"> <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">Privacy Policy</span></h1>
                <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-gray-400">We are committed to protecting your personal information and maintaining transparency in how we collect, use, and safeguard your data.</p>
            </div>
            <div class="animate__animated animate__fadeInUp mx-auto max-w-5xl overflow-hidden rounded-3xl border border-white/10 bg-[#111111] shadow-[0_0_35px_rgba(65,186,126,0.08)]">
                <div class="border-b border-white/10 bg-gradient-to-r from-red-500/5 via-[#111111] to-[#41BA7E]/10 p-6 sm:p-10">
                    <div class="mb-6 flex items-center gap-4">
                        <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-[#41BA7E]/30 bg-[#41BA7E]/10 text-[#41BA7E]">
                            <i class="bx bx-shield-quarter text-4xl"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-white md:text-2xl">Privacy & <span class="text-[#41BA7E]">Data Protection</span></h2>
                            <p class="mt-1 text-sm text-gray-400">Codernetix Privacy Policy</p>
                        </div>
                    </div>
                    <p class="text-sm leading-8 text-gray-300 md:text-base">At Codernetix, we value your privacy and are committed to protecting your personal information. This Privacy Policy outlines how we collect, use, disclose, and safeguard your data when you use our services, including custom software development, web and mobile application development, cloud solutions, hardware migration, and our ready-made software products.</p>
                </div>
                @php
                    $policies = [
                        [
                            'title' => 'Information We Collect',
                            'icon' => 'bx-data',
                            'description' => 'We may collect the following types of information:',
                            'points' => [
                                'Personal details such as your name, email address, phone number, and business information.',
                                'Billing and payment details for purchasing custom or ready-made software.',
                                'Technical information such as IP address, browser type, and device information.',
                                'Usage data regarding how you interact with our website and services.'
                            ]
                        ],
                        [
                            'title' => 'How We Use Your Information',
                            'icon' => 'bx-cog',
                            'description' => 'We use your data to:',
                            'points' => [
                                'Provide and deliver our services, including software solutions and support.',
                                'Process transactions and send invoices.',
                                'Improve our website, applications, and services.',
                                'Communicate with you regarding updates, offers, or important notices.',
                                'Ensure compliance with legal and regulatory requirements.'
                            ]
                        ],
                        [
                            'title' => 'Data Sharing and Disclosure',
                            'icon' => 'bx-share-alt',
                            'description' => 'We do not sell, rent, or trade your personal information. We may share your information only with:',
                            'points' => [
                                'Trusted service providers who assist us in delivering our services (e.g., payment gateways, cloud providers).',
                                'Legal authorities if required to comply with legal obligations or enforce our terms.'
                            ]
                        ],
                        [
                            'title' => 'Data Security',
                            'icon' => 'bx-lock-alt',
                            'description' => 'We implement appropriate technical, administrative, and physical security measures to protect your personal data from unauthorized access, loss, or misuse.',
                            'points' => []
                        ],
                        [
                            'title' => 'Your Rights',
                            'icon' => 'bx-user-check',
                            'description' => 'You have the right to:',
                            'points' => [
                                'Access, update, or delete your personal information.',
                                'Request a copy of the data we hold about you.',
                                'Opt-out of marketing communications at any time.'
                            ]
                        ],
                        [
                            'title' => 'Cookies and Tracking',
                            'icon' => 'bx-cookie',
                            'description' => 'Our website may use cookies and similar tracking technologies to enhance user experience and analyze website performance.',
                            'points' => []
                        ],
                        [
                            'title' => 'Third-Party Links',
                            'icon' => 'bx-link-external',
                            'description' => 'Our services may contain links to third-party websites. We are not responsible for the privacy practices or content of those sites.',
                            'points' => []
                        ],
                        [
                            'title' => 'Changes to This Privacy Policy',
                            'icon' => 'bx-refresh',
                            'description' => 'We may update this Privacy Policy from time to time. Any changes will be posted on this page with an updated effective date.',
                            'points' => []
                        ]
                    ];
                @endphp
                <div class="space-y-6 p-5 sm:p-10">
                    @foreach($policies as $policy)
                        <article class="group relative overflow-hidden rounded-2xl border border-white/10 bg-[#171717] p-5 transition-all duration-300 sm:p-7 {{ $loop->odd ? 'hover:border-[#41BA7E]/50 hover:shadow-[0_0_25px_rgba(65,186,126,0.08)]' : 'hover:border-red-500/50 hover:shadow-[0_0_25px_rgba(239,68,68,0.08)]' }}">
                            <div class="absolute bottom-0 left-0 top-0 w-[3px] {{ $loop->odd ? 'bg-[#41BA7E]' : 'bg-red-500' }}"></div>
                            <div class="mb-5 flex items-center gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl transition-all duration-300 {{ $loop->odd ? 'bg-[#41BA7E]/10 text-[#41BA7E] group-hover:bg-[#41BA7E] group-hover:text-black' : 'bg-red-500/10 text-red-500 group-hover:bg-red-500 group-hover:text-white' }}">
                                    <i class="bx {{ $policy['icon'] }} text-2xl"></i>
                                </div>
                                <h2 class="text-lg font-bold leading-tight text-white md:text-xl">
                                    <span class="{{ $loop->odd ? 'text-[#41BA7E]' : 'text-red-500' }}">{{ sprintf('%02d', $loop->iteration) }}.</span> {{ $policy['title'] }}
                                </h2>
                            </div>
                            <p class="text-sm leading-8 text-gray-400 md:text-base">{{ $policy['description'] }}</p>
                            @if(!empty($policy['points']))
                                <ul class="mt-5 space-y-3">
                                    @foreach($policy['points'] as $point)
                                        <li class="flex items-start gap-3">
                                            <i class="bx bx-check-circle mt-1 shrink-0 text-xl {{ $loop->parent->odd ? 'text-[#41BA7E]' : 'text-red-500' }}"></i>
                                            <span class="text-sm leading-7 text-gray-300">{{ $point }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </article>
                    @endforeach
                </div>
                <div class="border-t border-white/10 bg-gradient-to-r from-[#41BA7E]/5 via-[#111111] to-red-500/5 p-6 text-center sm:p-10">
                    <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl border border-[#41BA7E]/30 bg-[#41BA7E]/10 text-[#41BA7E]">
                        <i class="bx bx-shield text-4xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-white md:text-2xl">Your Privacy Is Our <span class="text-[#41BA7E]">Priority.</span></h3>
                    <p class="mx-auto mt-4 max-w-xl text-sm leading-7 text-gray-400">If you have any questions or concerns regarding our Privacy Policy or the handling of your personal information, please feel free to contact our team.</p>
                    <a href="mailto:{{ $siteSetting->email ?? 'info@codernetix.com' }}" class="group mt-6 inline-flex items-center justify-center gap-3 rounded-full bg-[#41BA7E] px-7 py-3.5 text-sm font-bold text-black transition-all duration-300 hover:-translate-y-1 hover:bg-red-500 hover:text-white">
                        <i class="bx bx-envelope text-xl"></i> Contact Our Team <i class="bx bx-right-arrow-alt text-xl transition-transform duration-300 group-hover:translate-x-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
