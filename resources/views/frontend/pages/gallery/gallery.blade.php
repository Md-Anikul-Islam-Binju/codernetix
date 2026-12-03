@extends('frontend.app')
@section('content')

    @php
        $galleryItems = collect([$firstItem ?? null])
            ->concat($secondSet ?? [])
            ->push($fourthItem ?? null)
            ->concat($gallery ?? [])
            ->filter(fn($item) => !empty($item->image))
            ->values();
    @endphp

    <section id="gallery" class="relative isolate z-10 overflow-hidden bg-transparent py-28 lg:py-36">
        <div class="pointer-events-none absolute -left-40 top-20 h-80 w-80 rounded-full bg-red-600/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-40 bottom-0 h-80 w-80 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>

        <div class="relative mx-auto container px-5 lg:px-8">

            <div class="animate__animated animate__fadeInUp mx-auto mb-14 max-w-3xl text-center">
                <div class="mb-4 flex items-center justify-center gap-3">
                    <span class="h-[2px] w-9 bg-red-500"></span>
                    <span class="text-lg font-semibold text-[#41BA7E]">Inside Codernetix</span>
                    <span class="h-[2px] w-9 bg-[#41BA7E]"></span>
                </div>

                <h2 class="text-3xl font-bold leading-tight text-white md:text-4xl lg:text-5xl">
                    <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent"> Moments That Matter</span><span class="text-red-500">.</span>
                </h2>

                <p class="mx-auto mt-5 max-w-2xl text-base leading-8 text-gray-400">
                    A collection of memorable experiences, meaningful connections, team collaborations, and special moments along our journey.
                </p>
            </div>

            <div id="galleryGrid" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-12 lg:auto-rows-[260px] lg:gap-6">

                @forelse($galleryItems as $item)

                    @php
                        $position = $loop->index;

                        if ($galleryItems->count() >= 4) {
                            $layout = match($position) {
                                0 => 'h-[350px] sm:col-span-2 lg:col-span-6 lg:row-span-2 lg:h-full',
                                1, 2 => 'h-[280px] lg:col-span-3 lg:h-full',
                                3 => 'h-[280px] sm:col-span-2 lg:col-span-6 lg:h-full',
                                default => 'h-[300px] lg:col-span-4 lg:h-full',
                            };
                        } else {
                            $layout = match($galleryItems->count()) {
                                1 => 'h-[350px] sm:col-span-2 lg:col-span-12 lg:row-span-2 lg:h-full',
                                2 => 'h-[350px] lg:col-span-6 lg:row-span-2 lg:h-full',
                                default => 'h-[300px] lg:col-span-4 lg:h-full',
                            };
                        }

                        $accent = $loop->odd
                            ? 'hover:border-[#41BA7E] hover:shadow-[0_0_30px_rgba(65,186,126,0.25)]'
                            : 'hover:border-red-500 hover:shadow-[0_0_30px_rgba(239,68,68,0.25)]';

                        $iconColor = $loop->odd
                            ? 'bg-[#41BA7E] text-black'
                            : 'bg-red-500 text-white';
                    @endphp

                    <button type="button"
                            class="gallery-item group relative w-full overflow-hidden rounded-2xl border border-white/10 bg-[#111111] text-left shadow-xl outline-none transition-all duration-500 focus-visible:ring-2 focus-visible:ring-[#41BA7E] {{ $layout }} {{ $accent }}"
                            aria-label="View gallery image {{ $loop->iteration }}">

                        <img src="{{ asset('images/gallery/'.$item->image) }}"
                             alt="{{ $item->title ?? 'Codernetix Gallery Image '.$loop->iteration }}"
                             class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110"
                             loading="{{ $loop->first ? 'eager' : 'lazy' }}">

                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/70 via-black/5 to-transparent opacity-70 transition-opacity duration-500 group-hover:opacity-100"></div>

                        @if(!empty($item->title) || !empty($item->category))
                            <div class="absolute bottom-0 left-0 right-0 p-5 lg:p-6">

                                @if(!empty($item->category) && is_string($item->category))
                                    <span class="text-xs font-bold uppercase tracking-widest {{ $loop->odd ? 'text-[#41BA7E]' : 'text-red-500' }}">
                                        {{ $item->category }}
                                    </span>
                                @endif

                                @if(!empty($item->title))
                                    <h3 class="mt-2 text-lg font-bold text-white lg:text-xl">
                                        {{ $item->title }}
                                    </h3>
                                @endif

                            </div>
                        @endif

                        <span class="absolute right-5 top-5 flex h-11 w-11 translate-y-2 items-center justify-center rounded-full opacity-0 shadow-lg transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100 group-focus-visible:translate-y-0 group-focus-visible:opacity-100 {{ $iconColor }}">
                            <i class="bx bx-expand text-2xl"></i>
                        </span>

                    </button>

                @empty

                    <div class="rounded-2xl border border-white/10 bg-[#111111] px-6 py-16 text-center sm:col-span-2 lg:col-span-12">
                        <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-full bg-[#41BA7E]/10 text-[#41BA7E]">
                            <i class="bx bx-images text-4xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white">No Gallery Images Available</h3>
                        <p class="mt-3 text-sm text-gray-400">More memorable moments will be available soon.</p>
                    </div>

                @endforelse

            </div>
        </div>
    </section>

    <div id="galleryLightbox"
         role="dialog"
         aria-modal="true"
         aria-label="Gallery image viewer"
         aria-hidden="true"
         tabindex="-1"
         class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/95 p-4 backdrop-blur-lg">

        <button id="galleryClose"
                type="button"
                aria-label="Close image"
                class="absolute right-5 top-5 z-20 flex h-12 w-12 items-center justify-center rounded-full border border-red-500/50 bg-red-500/10 text-red-500 transition-all duration-300 hover:bg-red-500 hover:text-white">
            <i class="bx bx-x text-3xl"></i>
        </button>

        <button id="galleryPrev"
                type="button"
                aria-label="Previous image"
                class="absolute left-3 top-1/2 z-20 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-[#41BA7E]/50 bg-black/80 text-[#41BA7E] transition-all duration-300 hover:bg-[#41BA7E] hover:text-black sm:left-8">
            <i class="bx bx-chevron-left text-3xl"></i>
        </button>

        <div class="flex max-w-6xl flex-col items-center gap-5">
            <img id="galleryLightboxImage"
                 alt=""
                 class="max-h-[78vh] max-w-[85vw] rounded-xl object-contain shadow-2xl">

            <p id="galleryLightboxCaption" class="text-center text-base font-medium text-white"></p>

            <span id="galleryCounter" class="rounded-full border border-white/10 bg-white/5 px-5 py-2 text-sm font-semibold tracking-widest text-[#41BA7E]"></span>
        </div>

        <button id="galleryNext"
                type="button"
                aria-label="Next image"
                class="absolute right-3 top-1/2 z-20 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-[#41BA7E]/50 bg-black/80 text-[#41BA7E] transition-all duration-300 hover:bg-[#41BA7E] hover:text-black sm:right-8">
            <i class="bx bx-chevron-right text-3xl"></i>
        </button>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const items = [...document.querySelectorAll('#galleryGrid .gallery-item')];
            const lightbox = document.getElementById('galleryLightbox');
            const image = document.getElementById('galleryLightboxImage');
            const caption = document.getElementById('galleryLightboxCaption');
            const counter = document.getElementById('galleryCounter');
            const closeBtn = document.getElementById('galleryClose');
            const prevBtn = document.getElementById('galleryPrev');
            const nextBtn = document.getElementById('galleryNext');

            if (!items.length) return;

            let currentIndex = 0;
            let previousFocus = null;
            let previousOverflow = '';

            document.body.appendChild(lightbox);

            const showImage = index => {
                currentIndex = (index + items.length) % items.length;

                const currentImage = items[currentIndex].querySelector('img');

                image.src = currentImage.src;
                image.alt = currentImage.alt;
                caption.textContent = currentImage.alt;
                counter.textContent = `${currentIndex + 1} / ${items.length}`;

                prevBtn.classList.toggle('hidden', items.length <= 1);
                nextBtn.classList.toggle('hidden', items.length <= 1);
            };

            const openLightbox = index => {
                previousFocus = document.activeElement;
                previousOverflow = document.body.style.overflow;

                showImage(index);

                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
                lightbox.setAttribute('aria-hidden', 'false');

                document.body.style.overflow = 'hidden';
                closeBtn.focus();
            };

            const closeLightbox = () => {
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                lightbox.setAttribute('aria-hidden', 'true');

                document.body.style.overflow = previousOverflow;

                previousFocus?.focus();
            };

            items.forEach((item, index) => {
                item.addEventListener('click', () => openLightbox(index));
            });

            closeBtn.addEventListener('click', closeLightbox);
            prevBtn.addEventListener('click', () => showImage(currentIndex - 1));
            nextBtn.addEventListener('click', () => showImage(currentIndex + 1));

            lightbox.addEventListener('click', event => {
                if (event.target === lightbox) closeLightbox();
            });

            document.addEventListener('keydown', event => {
                if (lightbox.classList.contains('hidden')) return;

                if (event.key === 'Escape') closeLightbox();
                if (event.key === 'ArrowLeft') showImage(currentIndex - 1);
                if (event.key === 'ArrowRight') showImage(currentIndex + 1);

                if (event.key === 'Tab') {
                    const buttons = [...lightbox.querySelectorAll('button')]
                        .filter(button => !button.classList.contains('hidden'));

                    const first = buttons[0];
                    const last = buttons[buttons.length - 1];

                    if (event.shiftKey && document.activeElement === first) {
                        event.preventDefault();
                        last.focus();
                    } else if (!event.shiftKey && document.activeElement === last) {
                        event.preventDefault();
                        first.focus();
                    }
                }
            });

            let touchStartX = 0;

            lightbox.addEventListener('touchstart', event => {
                touchStartX = event.changedTouches[0].screenX;
            }, { passive: true });

            lightbox.addEventListener('touchend', event => {
                const touchEndX = event.changedTouches[0].screenX;
                const difference = touchStartX - touchEndX;

                if (difference > 50) showImage(currentIndex + 1);
                if (difference < -50) showImage(currentIndex - 1);
            }, { passive: true });
        });
    </script>

@endsection
