@extends('frontend.app')
@section('content')

    <!-- product section -->
    @if($product->count() > 0)
    <section class="relative z-10 overflow-hidden bg-transparent z-10 py-28 lg:py-36">
        <div class="pointer-events-none absolute -left-32 top-20 h-80 w-80 rounded-full bg-red-600/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-32 bottom-0 h-80 w-80 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>
        <div class="relative mx-auto container px-5 lg:px-8">
            <div class="animate__animated animate__fadeInUp mx-auto mb-14 max-w-3xl text-center">
                <div class="mb-4 flex items-center justify-center gap-3">
                    <span class="h-[2px] w-9 bg-red-500"></span>
                    <span class="text-lg font-semibold text-[#41BA7E]">Our Products</span>
                    <span class="h-[2px] w-9 bg-[#41BA7E]"></span>
                </div>
                <h2 class="text-3xl font-bold text-white md:text-4xl lg:text-5xl"><span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">Explore Our Digital Solutions</span></h2>
                <p class="mx-auto mt-6 max-w-2xl text-base leading-8 text-gray-400">Discover innovative software products designed to simplify business processes, improve efficiency, and support long-term digital growth.</p>
            </div>
            <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach($product as $productData)
                <article class="group animate__animated animate__fadeInUp flex h-full flex-col overflow-hidden rounded-2xl border border-[#41BA7E]/30 bg-[#111111] transition-all duration-500 hover:-translate-y-2 hover:border-[#41BA7E] hover:shadow-[0_0_30px_rgba(65,186,126,0.25)]">
                    <div class="relative aspect-[16/10] overflow-hidden bg-[#191919]">
                        <img src="{{asset('images/product/'. $productData->image )}}" alt="Smart Retail and Online Commerce Management" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110" loading="lazy">
                    </div>
                    <div class="flex flex-1 flex-col p-6">
                        <h3 class="text-xl font-bold leading-snug text-white transition-colors duration-300 group-hover:text-[#41BA7E]">{{$productData->title}}</h3>
                        <div class="mt-auto pt-7">
                            <div class="mb-5 h-px bg-white/10"></div>
                            <a href="{{route('product.details',$productData->id)}}" class="inline-flex w-full items-center justify-between text-sm font-semibold text-[#41BA7E] transition-colors duration-300 hover:text-red-500">Explore Product <i class="bx bx-right-arrow-alt text-2xl transition-transform duration-300 group-hover:translate-x-2"></i></a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

@endsection
