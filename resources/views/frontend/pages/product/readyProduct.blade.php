@extends('frontend.app')
@section('content')
    <!-- PRODUCT DETAILS -->
    <section class="relative isolate overflow-hidden z-10 bg-transparent py-28 lg:py-36">
        <div class="pointer-events-none absolute -left-32 top-20 h-80 w-80 rounded-full bg-red-600/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-32 bottom-20 h-80 w-80 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>
        <div class="relative mx-auto container px-5 lg:px-8">
            <!-- SECTION HEADING -->
            <div class="animate__animated animate__fadeInUp mx-auto mb-14 max-w-3xl text-center">
                <div class="mb-4 flex items-center justify-center gap-3">
                    <span class="h-[2px] w-9 bg-red-500"></span>
                    <span class="text-lg font-semibold text-[#41BA7E]">Our Products</span>
                    <span class="h-[2px] w-9 bg-[#41BA7E]"></span>
                </div>
                <h2 class="text-3xl font-bold text-white md:text-4xl lg:text-5xl"><span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">Explore Our Digital Solutions</span></h2>
                <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-gray-400">Discover innovative software products designed to simplify business processes, improve efficiency, and support long-term digital growth.</p>
            </div>
            <!-- PRODUCT IMAGE & HIGHLIGHTS -->
            <div class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-12">
                <div class="animate__animated animate__fadeInLeft lg:col-span-8">
                    <div class="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#41BA7E]/30 bg-[#111111] p-3 transition-all duration-500 hover:border-[#41BA7E] hover:shadow-[0_0_35px_rgba(65,186,126,0.2)]">
                        <div class="mb-3 flex items-center justify-between px-2 py-2">
                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 rounded-full bg-red-500"></span>
                                <span class="h-3 w-3 rounded-full bg-yellow-500"></span>
                                <span class="h-3 w-3 rounded-full bg-[#41BA7E]"></span>
                            </div>
                            <span class="text-xs font-medium text-gray-500">Product Preview</span>
                            <i class="bx bx-desktop text-xl text-[#41BA7E]"></i>
                        </div>
                        <div class="relative flex flex-1 items-center justify-center overflow-hidden rounded-xl bg-[#191919]">
                            <img src="{{ asset('images/product/' . $product->image) }}" alt="{{ $product->title }}" class="h-auto w-full object-contain transition-transform duration-700 group-hover:scale-[1.03]">
                        </div>
                    </div>
                </div>
                <!-- KEY HIGHLIGHTS -->
                <div class="animate__animated animate__fadeInRight lg:col-span-4">
                    <div class="flex h-full flex-col rounded-2xl border border-red-500/30 bg-[#111111] p-6 transition-all duration-500 hover:border-[#41BA7E] hover:shadow-[0_0_30px_rgba(239,68,68,0.12)] lg:p-7">
                        <div class="mb-7 flex items-center gap-3">
                            <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#41BA7E]/10 text-[#41BA7E]"><i class="bx bx-star text-2xl"></i></span>
                            <div>
                                <h2 class="text-xl font-bold text-[#41BA7E]">Key Highlights</h2>
                                <span class="mt-2 block h-[2px] w-12 bg-red-500"></span>
                            </div>
                        </div>
                        <ul class="space-y-4">
                            <li class="flex items-center gap-3"><i class="bx bx-check-circle text-xl text-[#41BA7E]"></i><span class="text-sm text-gray-300">High Performance</span></li>
                            <li class="flex items-center gap-3"><i class="bx bx-check-circle text-xl text-red-500"></i><span class="text-sm text-gray-300">Easy Integration</span></li>
                            <li class="flex items-center gap-3"><i class="bx bx-check-circle text-xl text-[#41BA7E]"></i><span class="text-sm text-gray-300">Cost-Effective</span></li>
                            <li class="flex items-center gap-3"><i class="bx bx-check-circle text-xl text-red-500"></i><span class="text-sm text-gray-300">Scalable Solution</span></li>
                            <li class="flex items-center gap-3"><i class="bx bx-check-circle text-xl text-[#41BA7E]"></i><span class="text-sm text-gray-300">24/7 Support</span></li>
                            <li class="flex items-center gap-3"><i class="bx bx-check-circle text-xl text-red-500"></i><span class="text-sm text-gray-300">Secure Technology</span></li>
                            <li class="flex items-center gap-3"><i class="bx bx-check-circle text-xl text-[#41BA7E]"></i><span class="text-sm text-gray-300">User-Friendly UI</span></li>
                        </ul>
                        <!-- BUTTONS -->
                        <div class="mt-auto pt-10">
                            <div class="mb-6 h-px bg-white/10"></div>
                            <div class="grid grid-cols-2 gap-3">
                                <!-- Visit Button -->
                                <a href="{{ $product->link }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center gap-2 rounded-full border border-red-500/40 bg-red-500/10 px-4 py-3 text-sm font-semibold text-red-400 transition-all duration-300 hover:bg-red-500 hover:text-white"><i class="bx bx-link-external text-lg"></i> Visit</a>
                                <!-- Request Button -->
                                <button type="button" data-product-modal-open class="flex items-center justify-center gap-2 rounded-full bg-[#41BA7E] px-4 py-3 text-sm font-bold text-black transition-all duration-300 hover:-translate-y-1 hover:bg-red-500 hover:text-white"><i class="bx bx-send text-lg"></i> Request</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- PRODUCT DETAILS -->
            <div class="mt-12 overflow-hidden rounded-2xl border border-white/10 bg-[#101010]">
                <div class="border-b border-white/10 bg-gradient-to-r from-red-950/15 via-[#111111] to-[#41BA7E]/10 px-6 py-9 text-center sm:px-10">
                    <div class="mb-4 flex items-center justify-center gap-3">
                        <span class="h-[2px] w-9 bg-red-500"></span>
                        <span class="text-lg font-semibold text-[#41BA7E]">Product Overview</span>
                        <span class="h-[2px] w-9 bg-[#41BA7E]"></span>
                    </div>
                    <h2 class="text-2xl font-bold leading-tight text-white md:text-3xl lg:text-4xl"><span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">{{ $product->title }}</span></h2>
                    <p class="mx-auto mt-5 max-w-3xl text-base leading-8 text-gray-400">An innovative digital solution designed to simplify complex processes, improve operational efficiency, and support sustainable business growth through modern, scalable, and secure technology.</p>
                </div>
                <div class="space-y-8 px-4 py-8 sm:px-8 lg:px-12 lg:py-12">
                    @if(!empty($product->frontend_details))
                        <div class="overflow-hidden rounded-2xl border border-[#41BA7E]/20 bg-[#151515] transition-all duration-300 hover:border-[#41BA7E]/50">
                            <div class="flex items-center gap-4 border-b border-[#41BA7E]/20 bg-[#41BA7E]/5 px-5 py-5 sm:px-8">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#41BA7E]/10 text-[#41BA7E]"><i class="bx bx-code-alt text-2xl"></i></div>
                                <div class="min-w-0">
                                    <h3 class="text-xl font-bold text-[#41BA7E] md:text-2xl">Frontend Functionality</h3>
                                    <p class="mt-1 text-xs text-gray-400 sm:text-sm">User Interface & Experience</p>
                                </div>
                            </div>
                            <div class="min-w-0 overflow-x-auto px-5 py-6 text-sm leading-7 text-gray-300 sm:px-8 sm:py-8 sm:text-base [&_h1]:mb-4 [&_h1]:mt-7 [&_h1]:text-2xl [&_h1]:font-bold [&_h2]:mb-4 [&_h2]:mt-7 [&_h2]:text-xl [&_h2]:font-bold [&_h3]:mb-3 [&_h3]:mt-6 [&_h3]:text-lg [&_h3]:font-semibold [&_h4]:my-3 [&_h4]:font-semibold [&_h5]:my-3 [&_h5]:font-semibold [&_h6]:my-3 [&_h6]:font-semibold [&_p]:mb-4 [&_ul]:my-4 [&_ul]:list-disc [&_ul]:pl-6 [&_ol]:my-4 [&_ol]:list-decimal [&_ol]:pl-6 [&_li]:mb-2 [&_li]:pl-1 [&_strong]:font-semibold [&_strong]:text-white [&_b]:text-white [&_hr]:my-7 [&_hr]:border-white/10 [&_a]:underline [&_img]:my-5 [&_img]:max-w-full [&_img]:rounded-xl [&_img]:h-auto [&_table]:my-5 [&_table]:w-full [&_table]:border-collapse [&_td]:border [&_td]:border-white/10 [&_td]:p-3 [&_th]:border [&_th]:border-white/10 [&_th]:bg-white/5 [&_th]:p-3 [&_blockquote]:my-4 [&_blockquote]:border-l-2 [&_blockquote]:pl-4 [&>*:first-child]:mt-0 [&>*:last-child]:mb-0 break-words [&_h1]:text-[#41BA7E] [&_h2]:text-[#41BA7E] [&_h3]:text-[#41BA7E] [&_h4]:text-[#41BA7E] [&_h5]:text-[#41BA7E] [&_h6]:text-[#41BA7E] [&_a]:text-[#41BA7E] [&_li]:marker:text-[#41BA7E] [&_blockquote]:border-[#41BA7E]">
                                {!! $product->frontend_details !!}
                            </div>
                        </div>
                    @endif
                    @if(!empty($product->backend_details))
                        <div class="overflow-hidden rounded-2xl border border-red-500/20 bg-[#151515] transition-all duration-300 hover:border-red-500/50">
                            <div class="flex items-center gap-4 border-b border-red-500/20 bg-red-500/5 px-5 py-5 sm:px-8">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-red-500/10 text-red-500"><i class="bx bx-server text-2xl"></i></div>
                                <div class="min-w-0">
                                    <h3 class="text-xl font-bold text-red-500 md:text-2xl">Backend & Management Features</h3>
                                    <p class="mt-1 text-xs text-gray-400 sm:text-sm">Administration & System Management</p>
                                </div>
                            </div>
                            <div class="min-w-0 overflow-x-auto px-5 py-6 text-sm leading-7 text-gray-300 sm:px-8 sm:py-8 sm:text-base [&_h1]:mb-4 [&_h1]:mt-7 [&_h1]:text-2xl [&_h1]:font-bold [&_h2]:mb-4 [&_h2]:mt-7 [&_h2]:text-xl [&_h2]:font-bold [&_h3]:mb-3 [&_h3]:mt-6 [&_h3]:text-lg [&_h3]:font-semibold [&_h4]:my-3 [&_h4]:font-semibold [&_h5]:my-3 [&_h5]:font-semibold [&_h6]:my-3 [&_h6]:font-semibold [&_p]:mb-4 [&_ul]:my-4 [&_ul]:list-disc [&_ul]:pl-6 [&_ol]:my-4 [&_ol]:list-decimal [&_ol]:pl-6 [&_li]:mb-2 [&_li]:pl-1 [&_strong]:font-semibold [&_strong]:text-white [&_b]:text-white [&_hr]:my-7 [&_hr]:border-white/10 [&_a]:underline [&_img]:my-5 [&_img]:max-w-full [&_img]:rounded-xl [&_img]:h-auto [&_table]:my-5 [&_table]:w-full [&_table]:border-collapse [&_td]:border [&_td]:border-white/10 [&_td]:p-3 [&_th]:border [&_th]:border-white/10 [&_th]:bg-white/5 [&_th]:p-3 [&_blockquote]:my-4 [&_blockquote]:border-l-2 [&_blockquote]:pl-4 [&>*:first-child]:mt-0 [&>*:last-child]:mb-0 break-words [&_h1]:text-red-500 [&_h2]:text-red-500 [&_h3]:text-red-500 [&_h4]:text-red-500 [&_h5]:text-red-500 [&_h6]:text-red-500 [&_a]:text-red-500 [&_li]:marker:text-red-500 [&_blockquote]:border-red-500">
                                {!! $product->backend_details !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>


            <div class="mt-14 rounded-2xl border border-[#41BA7E]/30 bg-gradient-to-r from-[#41BA7E]/10 via-[#111111] to-red-500/10 px-6 py-10 text-center sm:px-10">
                <h2 class="text-2xl font-bold text-white md:text-3xl"><span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">Interested in This Product?</span></h2>
                <p class="mx-auto mt-4 max-w-xl text-sm leading-7 text-gray-400">Get in touch with our team to learn more about this solution and how it can support your business requirements.</p>
                <button type="button" data-product-modal-open class="group mt-7 inline-flex items-center gap-3 rounded-full bg-[#41BA7E] px-8 py-4 font-bold text-black transition-all duration-300 hover:-translate-y-1 hover:bg-red-500 hover:text-white">Request This Product <i class="bx bx-right-arrow-alt text-2xl transition-transform duration-300 group-hover:translate-x-1"></i></button>
            </div>
        </div>
    </section>
    <!-- PRODUCT REQUEST MODAL -->
    <div id="productRequestModal" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/80 backdrop-blur-sm p-4" role="dialog" aria-modal="true" aria-labelledby="productRequestModalLabel" aria-hidden="true">
        <div id="productModalContent" class="relative max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-2xl border border-[#41BA7E]/30 bg-[#111111] shadow-[0_0_40px_rgba(65,186,126,0.2)]">
            <!-- MODAL HEADER -->
            <div class="flex items-center justify-between border-b border-white/10 px-6 py-5">
                <h2 id="productRequestModalLabel" class="text-xl font-bold text-white">Request for <span class="text-[#41BA7E]">Product</span></h2>
                <button type="button" data-product-modal-close aria-label="Close modal" class="flex h-9 w-9 items-center justify-center rounded-full bg-red-500/10 text-red-500 transition-all duration-300 hover:bg-red-500 hover:text-white"><i class="bx bx-x text-2xl"></i></button>
            </div>
            <!-- MODAL FORM -->
            <form method="POST" action="{{ route('product.request.submit') }}">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="space-y-4 p-6">
                    <!-- SELECTED PRODUCT -->
                    <div class="rounded-xl border border-[#41BA7E]/20 bg-[#41BA7E]/5 p-4">
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Selected Product</p>
                        <h3 class="mt-1 font-bold text-[#41BA7E]">{{ $product->title }}</h3>
                    </div>
                    <!-- NAME -->
                    <div>
                        <label for="requestName" class="mb-2 block text-sm font-medium text-gray-300">Name <span class="text-red-500">*</span></label>
                        <input type="text" id="requestName" name="name" value="{{ old('name') }}" placeholder="Enter your name" class="w-full rounded-lg border border-white/10 bg-[#191919] px-4 py-3 text-sm text-white outline-none transition-all placeholder:text-gray-500 focus:border-[#41BA7E] focus:ring-1 focus:ring-[#41BA7E]" required>
                        @error('name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- EMAIL -->
                    <div>
                        <label for="requestEmail" class="mb-2 block text-sm font-medium text-gray-300">Email <span class="text-red-500">*</span></label>
                        <input type="email" id="requestEmail" name="email" value="{{ old('email') }}" placeholder="Enter your email" class="w-full rounded-lg border border-white/10 bg-[#191919] px-4 py-3 text-sm text-white outline-none transition-all placeholder:text-gray-500 focus:border-[#41BA7E] focus:ring-1 focus:ring-[#41BA7E]" required>
                        @error('email')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- PHONE -->
                    <div>
                        <label for="requestPhone" class="mb-2 block text-sm font-medium text-gray-300">Phone <span class="text-red-500">*</span></label>
                        <input type="tel" id="requestPhone" name="phone" value="{{ old('phone') }}" placeholder="Enter your phone number" class="w-full rounded-lg border border-white/10 bg-[#191919] px-4 py-3 text-sm text-white outline-none transition-all placeholder:text-gray-500 focus:border-[#41BA7E] focus:ring-1 focus:ring-[#41BA7E]" required>
                        @error('phone')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- ADDRESS -->
                    <div>
                        <label for="requestAddress" class="mb-2 block text-sm font-medium text-gray-300">Address <span class="text-red-500">*</span></label>
                        <textarea id="requestAddress" name="address" rows="2" placeholder="Enter your address" class="w-full resize-none rounded-lg border border-white/10 bg-[#191919] px-4 py-3 text-sm text-white outline-none transition-all placeholder:text-gray-500 focus:border-[#41BA7E] focus:ring-1 focus:ring-[#41BA7E]" required>{{ old('address') }}</textarea>
                        @error('address')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <!-- RECAPTCHA -->
                    <div class="overflow-x-auto">
                        <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}" data-theme="dark"></div>
                        @error('g-recaptcha-response')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <!-- MODAL FOOTER -->
                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-white/10 px-6 py-5">
                    <button type="button" data-product-modal-close class="rounded-full border border-red-500/40 bg-red-500/10 px-6 py-3 text-sm font-semibold text-red-500 transition-all duration-300 hover:bg-red-500 hover:text-white">Cancel</button>
                    <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#41BA7E] px-6 py-3 text-sm font-bold text-black transition-all duration-300 hover:bg-red-500 hover:text-white"><i class="bx bx-send text-lg"></i> Send Request</button>
                </div>
            </form>
        </div>
    </div>
    <!-- GOOGLE RECAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <!-- PRODUCT MODAL JAVASCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('productRequestModal');
            const openButtons = document.querySelectorAll('[data-product-modal-open]');
            const closeButtons = modal.querySelectorAll('[data-product-modal-close]');
            let previousFocus = null;
            let previousOverflow = '';
            document.body.appendChild(modal);
            const openModal = () => {
                if (!modal.classList.contains('hidden')) return;
                previousFocus = document.activeElement;
                previousOverflow = document.body.style.overflow;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
                document.getElementById('requestName').focus();
            };
            const closeModal = () => {
                if (modal.classList.contains('hidden')) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = previousOverflow;
                previousFocus?.focus();
            };
            openButtons.forEach(button => button.addEventListener('click', openModal));
            closeButtons.forEach(button => button.addEventListener('click', closeModal));
            modal.addEventListener('click', event => {
                if (event.target === modal) closeModal();
            });
            document.addEventListener('keydown', event => {
                if (modal.classList.contains('hidden')) return;
                if (event.key === 'Escape') closeModal();
                if (event.key === 'Tab') {
                    const focusable = [...modal.querySelectorAll('button, input:not([type="hidden"]), textarea, iframe, a[href]')].filter(element => !element.disabled && element.getClientRects().length);
                    const first = focusable[0];
                    const last = focusable[focusable.length - 1];
                    if (!first || !last) return;
                    if (event.shiftKey && document.activeElement === first) {
                        event.preventDefault();
                        last.focus();
                    } else if (!event.shiftKey && document.activeElement === last) {
                        event.preventDefault();
                        first.focus();
                    }
                }
            });
            @if($errors->hasAny(['name', 'email', 'phone', 'address', 'g-recaptcha-response']))
            openModal();
            @endif
        });
    </script>
@endsection
