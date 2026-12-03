@extends('frontend.app')
@section('content')
    <section class="relative isolate z-10 overflow-hidden bg-transparent py-28 lg:py-36">
        <div class="pointer-events-none absolute -left-32 top-20 h-80 w-80 rounded-full bg-red-600/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-32 bottom-0 h-80 w-80 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>
        <div class="relative mx-auto container px-5 lg:px-8">
            <div class="animate__animated animate__fadeInUp mx-auto mb-16 max-w-3xl text-center">
                <div class="mb-4 flex items-center justify-center gap-3">
                    <span class="h-[2px] w-9 bg-red-500"></span>
                    <span class="text-lg font-semibold text-[#41BA7E]">Get In Touch</span>
                    <span class="h-[2px] w-9 bg-[#41BA7E]"></span>
                </div>
                <h2 class="text-3xl font-bold leading-tight text-white md:text-4xl lg:text-5xl"> <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">Let's Build Something Great Together</span></h2>
                <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-gray-400">Whether you have a business idea, need a technology solution, or simply want to ask a question, our team is ready to connect.</p>
            </div>
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="animate__animated animate__fadeInLeft relative lg:col-span-5">
                    <div class="pointer-events-none absolute inset-0 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>
                    <div class="group relative mx-auto max-w-lg">
                        <img src="{{ asset('frontend/image/contact.png') }}" alt="Codernetix customer support and communication" class="relative z-10 h-auto w-full object-contain transition-transform duration-700 group-hover:scale-105" loading="lazy">
                    </div>
                    <div class="mt-8 text-center">
                        <h3 class="text-2xl font-bold text-white">We're Here to <span class="text-[#41BA7E]">Help.</span></h3>
                        <p class="mx-auto mt-3 max-w-sm text-sm leading-7 text-gray-400">Let's discuss your ideas and discover how technology can help your business grow.</p>
                    </div>
                </div>
                <div class="animate__animated animate__fadeInRight min-w-0 lg:col-span-7">
                    <div class="rounded-3xl border border-white/10 bg-[#101010] p-6 shadow-[0_0_35px_rgba(65,186,126,0.06)] sm:p-9">
                        <div class="mb-8">
                            <div class="mb-4 flex items-center gap-3">
                                <span class="h-[2px] w-9 bg-red-500"></span>
                                <span class="text-sm font-semibold uppercase tracking-widest text-[#41BA7E]">Send Your Message</span>
                            </div>
                            <h3 class="text-2xl font-bold text-white md:text-3xl">How Can We <span class="text-[#41BA7E]">Help You?</span></h3>
                            <p class="mt-3 text-sm leading-7 text-gray-400">Fill out the form below and share your project requirements with us.</p>
                        </div>
                        @if(session('success'))
                            <div role="status" class="mb-5 flex items-start gap-3 rounded-xl border border-[#41BA7E]/30 bg-[#41BA7E]/10 p-4 text-sm text-[#41BA7E]">
                                <i class="bx bx-check-circle text-xl"></i>
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif
                        @if(session('error'))
                            <div role="alert" class="mb-5 flex items-start gap-3 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-400">
                                <i class="bx bx-error-circle text-xl"></i>
                                <span>{{ session('error') }}</span>
                            </div>
                        @endif
                        <form id="contactForm" action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                            @csrf
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="contactName" class="mb-2 block text-sm font-medium text-gray-300">Your Name <span class="text-red-500">*</span></label>
                                    <input type="text" id="contactName" name="name" value="{{ old('name') }}" placeholder="Enter your name" autocomplete="name" required class="w-full rounded-xl border border-white/10 bg-[#191919] px-5 py-4 text-sm text-white outline-none transition-all duration-300 placeholder:text-gray-500 focus:border-[#41BA7E] focus:ring-2 focus:ring-[#41BA7E]/10">
                                    @error('name')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="contactEmail" class="mb-2 block text-sm font-medium text-gray-300">Your Email <span class="text-red-500">*</span></label>
                                    <input type="email" id="contactEmail" name="email" value="{{ old('email') }}" placeholder="Enter your email" autocomplete="email" required class="w-full rounded-xl border border-white/10 bg-[#191919] px-5 py-4 text-sm text-white outline-none transition-all duration-300 placeholder:text-gray-500 focus:border-[#41BA7E] focus:ring-2 focus:ring-[#41BA7E]/10">
                                    @error('email')
                                    <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div>
                                <label for="contactPhone" class="mb-2 block text-sm font-medium text-gray-300">Phone Number</label>
                                <input type="tel" id="contactPhone" name="phone" value="{{ old('phone') }}" placeholder="Enter your phone number" autocomplete="tel" class="w-full rounded-xl border border-white/10 bg-[#191919] px-5 py-4 text-sm text-white outline-none transition-all duration-300 placeholder:text-gray-500 focus:border-[#41BA7E] focus:ring-2 focus:ring-[#41BA7E]/10">
                                @error('phone')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="contactSubject" class="mb-2 block text-sm font-medium text-gray-300">Subject <span class="text-red-500">*</span></label>
                                <input type="text" id="contactSubject" name="subject" value="{{ old('subject') }}" placeholder="Enter your subject" required class="w-full rounded-xl border border-white/10 bg-[#191919] px-5 py-4 text-sm text-white outline-none transition-all duration-300 placeholder:text-gray-500 focus:border-[#41BA7E] focus:ring-2 focus:ring-[#41BA7E]/10">
                                @error('subject')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="contactMessage" class="mb-2 block text-sm font-medium text-gray-300">Your Message <span class="text-red-500">*</span></label>
                                <textarea id="contactMessage" name="message" rows="5" placeholder="Tell us about your project..." required class="w-full resize-y rounded-xl border border-white/10 bg-[#191919] px-5 py-4 text-sm leading-7 text-white outline-none transition-all duration-300 placeholder:text-gray-500 focus:border-[#41BA7E] focus:ring-2 focus:ring-[#41BA7E]/10">{{ old('message') }}</textarea>
                                @error('message')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="overflow-x-auto">
                                <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}" data-theme="dark"></div>
                                @error('g-recaptcha-response')
                                <p class="mt-2 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit" class="group flex w-full items-center justify-center gap-3 rounded-xl bg-[#41BA7E] px-7 py-4 text-base font-bold text-black transition-all duration-300 hover:-translate-y-1 hover:bg-red-500 hover:text-white hover:shadow-[0_0_25px_rgba(239,68,68,0.25)]">
                                Send Message
                                <i class="bx bx-send text-xl transition-transform duration-300 group-hover:translate-x-1 group-hover:-translate-y-1"></i>
                            </button>
                            <p class="text-center text-xs leading-6 text-gray-500">Share your requirements with us and our team will get back to you as soon as possible.</p>
                        </form>
                    </div>
                </div>
            </div>
            @php
                $phone = trim($siteSetting->phone ?? '');
                $phone = preg_replace('/[^\d+]/', '', $phone);
                if ($phone && !str_starts_with($phone, '+')) {
                    $phone = str_starts_with($phone, '880') ? '+' . $phone : '+880' . ltrim($phone, '0');
                }
                $website = trim($siteSetting->site_link ?? '');
                $websiteUrl = $website && !preg_match('/^https?:\/\//i', $website) ? 'https://' . $website : $website;
                $contactItems = [
                    ['title' => 'Address', 'icon' => 'bxs-map', 'value' => $siteSetting->address ?? '', 'link' => null],
                    ['title' => 'Mail Us', 'icon' => 'bxs-envelope', 'value' => $siteSetting->email ?? '', 'link' => 'mailto:' . ($siteSetting->email ?? '')],
                    ['title' => 'Telephone', 'icon' => 'bxs-phone', 'value' => $phone, 'link' => 'tel:' . $phone],
                    ['title' => 'Website', 'icon' => 'bx-globe', 'value' => $website, 'link' => $websiteUrl],
                ];
            @endphp
            <div class="mt-20 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($contactItems as $item)
                    <div class="group min-w-0 rounded-2xl border border-white/10 bg-[#111111] p-7 transition-all duration-300 hover:-translate-y-2 {{ $loop->odd ? 'hover:border-[#41BA7E] hover:shadow-[0_0_25px_rgba(65,186,126,0.15)]' : 'hover:border-red-500 hover:shadow-[0_0_25px_rgba(239,68,68,0.15)]' }}">
                        <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-xl transition-all duration-300 {{ $loop->odd ? 'bg-[#41BA7E]/10 text-[#41BA7E] group-hover:bg-[#41BA7E] group-hover:text-black' : 'bg-red-500/10 text-red-500 group-hover:bg-red-500 group-hover:text-white' }}">
                            <i class="bx {{ $item['icon'] }} text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white">{{ $item['title'] }}</h3>
                        @if(!empty($item['value']))
                            @if(!empty($item['link']))
                                <a href="{{ $item['link'] }}" @if($item['title'] === 'Website') target="_blank" rel="noopener noreferrer" @endif class="mt-3 block break-words text-sm leading-7 text-gray-400 transition-colors duration-300 hover:text-[#41BA7E]">{{ $item['value'] }}</a>
                            @else
                                <p class="mt-3 break-words text-sm leading-7 text-gray-400">{{ $item['value'] }}</p>
                            @endif
                        @else
                            <p class="mt-3 text-sm text-gray-500">Not available</p>
                        @endif
                    </div>
                @endforeach
            </div>
            @if(!empty($siteSetting->address))
                <div class="mt-16">
                    <div class="mb-8 text-center">
                        <h3 class="text-2xl font-bold text-white md:text-3xl">Find Us <span class="text-[#41BA7E]">On The Map</span></h3>
                        <p class="mt-3 text-sm text-gray-400">{{ $siteSetting->address }}</p>
                    </div>
                    <div class="overflow-hidden rounded-2xl border border-[#41BA7E]/30 bg-[#111111] shadow-[0_0_35px_rgba(65,186,126,0.08)]">
                        <iframe title="Codernetix Office Location" src="https://maps.google.com/maps?q={{ urlencode($siteSetting->address) }}&amp;t=&amp;z=15&amp;ie=UTF8&amp;iwloc=&amp;output=embed" class="block h-[350px] w-full border-0 md:h-[450px]" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                </div>
            @endif
        </div>
    </section>
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endsection
