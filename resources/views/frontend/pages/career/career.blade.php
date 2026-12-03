@extends('frontend.app')
@section('content')

    <section id="careers" class="relative isolate z-10 overflow-hidden bg-transparent py-28 lg:py-36">
        <div class="pointer-events-none absolute -left-32 top-32 h-80 w-80 rounded-full bg-red-600/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-32 bottom-0 h-80 w-80 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>

        <div class="relative mx-auto container px-5 lg:px-8">
            <div class="animate__animated animate__fadeInUp mx-auto mb-14 max-w-3xl text-center">
                <div class="mb-4 flex items-center justify-center gap-3">
                    <span class="h-[2px] w-9 bg-red-500"></span>
                    <span class="text-lg font-semibold text-[#41BA7E]">Join Our Team</span>
                    <span class="h-[2px] w-9 bg-[#41BA7E]"></span>
                </div>

                <h2 class="text-3xl font-bold leading-tight text-white md:text-4xl lg:text-5xl">
                    <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">Exciting Career Opportunities</span>
                </h2>

                <p class="mx-auto mt-6 max-w-3xl text-base leading-8 text-gray-400">
                    Codernetix is always looking for talented individuals to join our team. Explore available positions and become part of a dynamic environment that values innovation, professional growth, and excellence.
                </p>
            </div>

            <div class="mx-auto container space-y-6">

                @forelse($career as $job)

                    <article class="group animate__animated animate__fadeInUp relative overflow-hidden rounded-2xl border border-white/10 bg-[#111111] p-6 shadow-xl transition-all duration-500 hover:-translate-y-1 hover:border-[#41BA7E]/60 hover:shadow-[0_0_35px_rgba(65,186,126,0.13)] lg:p-8">

                        <div class="absolute bottom-0 left-0 top-0 w-1 bg-gradient-to-b from-red-500 to-[#41BA7E]"></div>

                        <div class="flex flex-col gap-7 lg:flex-row lg:items-center lg:justify-between">

                            <div class="min-w-0 flex-1">

                                <div class="mb-4 flex flex-wrap items-center gap-3">

                                <span class="inline-flex items-center gap-2 rounded-full border border-[#41BA7E]/30 bg-[#41BA7E]/10 px-3 py-1.5 text-xs font-semibold text-[#41BA7E]">
                                    <span class="h-2 w-2 animate-pulse rounded-full bg-[#41BA7E]"></span>
                                    Career Opportunity
                                </span>

                                    @if(!empty($job->type))
                                        <span class="rounded-full border border-red-500/30 bg-red-500/10 px-3 py-1.5 text-xs font-semibold text-red-400">
                                        {{ $job->type }}
                                    </span>
                                    @endif

                                </div>

                                <h3 class="text-xl font-bold text-white transition-colors duration-300 group-hover:text-[#41BA7E] md:text-2xl">
                                    {{ $job->title }}
                                </h3>

                                @if(!empty($job->subtitle))
                                    <p class="mt-2 text-sm text-gray-400">
                                        {{ $job->subtitle }}
                                    </p>
                                @endif

                                <div class="mt-5 flex flex-wrap gap-x-6 gap-y-3">

                                    @if(!empty($job->location))
                                        <span class="inline-flex items-center gap-2 text-sm text-gray-400">
                                        <i class="bx bx-map text-xl text-[#41BA7E]"></i>
                                        {{ $job->location }}
                                    </span>
                                    @endif

                                    @if(!empty($job->duration))
                                        <span class="inline-flex items-center gap-2 text-sm text-gray-400">
                                        <i class="bx bx-time-five text-xl text-red-500"></i>
                                        {{ $job->duration }}
                                    </span>
                                    @endif

                                    @if(!empty($job->work_type))
                                        <span class="inline-flex items-center gap-2 text-sm text-gray-400">
                                        <i class="bx bx-laptop text-xl text-[#41BA7E]"></i>
                                        {{ $job->work_type }}
                                    </span>
                                    @endif

                                    <span class="inline-flex items-center gap-2 text-sm text-gray-400">
                                    <i class="bx bx-calendar text-xl text-red-500"></i>
                                    Posted: {{ date('d M Y', strtotime($job->created_at)) }}
                                </span>

                                </div>

                                @if(!empty($job->deadline))
                                    <p class="mt-4 text-sm text-gray-400">
                                        Application Deadline:
                                        <span class="font-semibold text-red-400">
                                        {{ date('d M Y', strtotime($job->deadline)) }}
                                    </span>
                                    </p>
                                @endif

                            </div>

                            <div class="flex shrink-0 flex-col gap-3 sm:flex-row lg:items-center">

                                <button type="button" data-job-open="jobDetailsModal{{ $job->id }}" aria-haspopup="dialog" aria-controls="jobDetailsModal{{ $job->id }}" class="inline-flex items-center justify-center gap-2 rounded-full border border-[#41BA7E] px-7 py-3 text-sm font-semibold text-[#41BA7E] transition-all duration-300 hover:bg-[#41BA7E] hover:text-black hover:shadow-[0_0_20px_rgba(65,186,126,0.25)]">
                                    <i class="bx bx-show text-xl"></i>
                                    View Details
                                </button>

                                <a href="{{ route('career.details', $job->id) }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#41BA7E] px-7 py-3 text-sm font-bold text-black transition-all duration-300 hover:-translate-y-1 hover:bg-red-500 hover:text-white hover:shadow-[0_0_25px_rgba(239,68,68,0.25)]">
                                    Apply Now
                                    <i class="bx bx-right-arrow-alt text-xl"></i>
                                </a>

                            </div>

                        </div>
                    </article>

                    <dialog id="jobDetailsModal{{ $job->id }}" aria-labelledby="jobModalTitle{{ $job->id }}" class="fixed inset-0 m-auto max-h-[90vh] w-[calc(100%-2rem)] max-w-3xl overflow-hidden rounded-2xl border border-[#41BA7E]/30 bg-[#101010] p-0 text-white shadow-[0_0_45px_rgba(65,186,126,0.15)] backdrop:bg-black/85 backdrop:backdrop-blur-md">

                        <div class="flex max-h-[90vh] flex-col">

                            <div class="flex shrink-0 items-center justify-between gap-4 border-b border-white/10 px-5 py-5 sm:px-7">

                                <div>
                                    <p class="mb-1 text-xs font-semibold uppercase tracking-widest text-[#41BA7E]">Codernetix Careers</p>
                                    <h2 id="jobModalTitle{{ $job->id }}" class="text-xl font-bold text-white">Job Details</h2>
                                </div>

                                <button type="button" data-job-close aria-label="Close job details" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-white/10 text-gray-400 transition-all duration-300 hover:border-red-500 hover:bg-red-500 hover:text-white">
                                    <i class="bx bx-x text-2xl"></i>
                                </button>

                            </div>

                            <div class="min-h-0 flex-1 overflow-y-auto scroll-smooth px-5 py-7 sm:px-7 [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-track]:bg-[#080808] [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-thumb]:bg-gradient-to-b [&::-webkit-scrollbar-thumb]:from-red-600 [&::-webkit-scrollbar-thumb]:to-[#41BA7E]">

                                <div class="mb-7">

                                <span class="mb-3 inline-block rounded-full bg-red-500/10 px-4 py-2 text-xs font-bold uppercase tracking-widest text-red-400">
                                    Career Opportunity
                                </span>

                                    <h3 class="text-2xl font-extrabold leading-tight text-[#41BA7E] sm:text-3xl">
                                        {{ $job->title }}
                                    </h3>

                                    <div class="mt-4 flex items-center gap-2 text-sm text-gray-400">
                                        <i class="bx bx-calendar text-xl text-red-500"></i>
                                        Circular Date: {{ date('d M Y', strtotime($job->created_at)) }}
                                    </div>

                                </div>

                                <div class="mb-8 grid grid-cols-1 gap-5 rounded-xl border border-white/10 bg-[#181818] p-5 sm:grid-cols-2">

                                    <div>
                                        <p class="text-xs text-gray-500">Company</p>
                                        <p class="mt-1 text-sm font-semibold text-white">Codernetix</p>
                                    </div>

                                    @if(!empty($job->type))
                                        <div>
                                            <p class="text-xs text-gray-500">Employment Type</p>
                                            <p class="mt-1 text-sm font-semibold text-white">{{ $job->type }}</p>
                                        </div>
                                    @endif

                                    @if(!empty($job->location))
                                        <div>
                                            <p class="text-xs text-gray-500">Location</p>
                                            <p class="mt-1 text-sm font-semibold text-white">{{ $job->location }}</p>
                                        </div>
                                    @endif

                                    @if(!empty($job->duration))
                                        <div>
                                            <p class="text-xs text-gray-500">Duration</p>
                                            <p class="mt-1 text-sm font-semibold text-white">{{ $job->duration }}</p>
                                        </div>
                                    @endif

                                    @if(!empty($job->work_type))
                                        <div>
                                            <p class="text-xs text-gray-500">Work Arrangement</p>
                                            <p class="mt-1 text-sm font-semibold text-white">{{ $job->work_type }}</p>
                                        </div>
                                    @endif

                                    @if(!empty($job->deadline))
                                        <div>
                                            <p class="text-xs text-gray-500">Application Deadline</p>
                                            <p class="mt-1 text-sm font-semibold text-red-400">{{ date('d M Y', strtotime($job->deadline)) }}</p>
                                        </div>
                                    @endif

                                </div>

                                <div class="mb-5 flex items-center gap-3">
                                    <span class="h-7 w-1 rounded-full bg-[#41BA7E]"></span>
                                    <h3 class="text-xl font-bold text-white">Job Description</h3>
                                </div>

                                <div class="break-words text-sm leading-8 text-gray-300
                                [&_h1]:mb-4 [&_h1]:mt-7 [&_h1]:text-2xl [&_h1]:font-bold [&_h1]:text-[#41BA7E]
                                [&_h2]:mb-4 [&_h2]:mt-7 [&_h2]:text-xl [&_h2]:font-bold [&_h2]:text-[#41BA7E]
                                [&_h3]:mb-3 [&_h3]:mt-6 [&_h3]:text-lg [&_h3]:font-bold [&_h3]:text-[#41BA7E]
                                [&_h4]:mb-3 [&_h4]:mt-5 [&_h4]:text-base [&_h4]:font-bold [&_h4]:text-white
                                [&_h5]:mb-3 [&_h5]:mt-5 [&_h5]:font-bold [&_h5]:text-white
                                [&_h6]:mb-3 [&_h6]:mt-5 [&_h6]:font-bold [&_h6]:text-white
                                [&_p]:mb-4 [&_p]:leading-8
                                [&_ul]:my-4 [&_ul]:list-disc [&_ul]:space-y-2 [&_ul]:pl-6
                                [&_ol]:my-4 [&_ol]:list-decimal [&_ol]:space-y-2 [&_ol]:pl-6
                                [&_li]:pl-1 [&_li::marker]:text-[#41BA7E]
                                [&_strong]:font-semibold [&_strong]:text-white
                                [&_b]:font-semibold [&_b]:text-white
                                [&_hr]:my-7 [&_hr]:border-white/10
                                [&_a]:font-medium [&_a]:text-[#41BA7E] [&_a]:underline
                                [&_img]:my-5 [&_img]:h-auto [&_img]:max-w-full [&_img]:rounded-xl
                                [&_table]:my-5 [&_table]:block [&_table]:w-full [&_table]:overflow-x-auto [&_table]:border-collapse
                                [&_td]:border [&_td]:border-white/10 [&_td]:p-3
                                [&_th]:border [&_th]:border-white/10 [&_th]:bg-white/5 [&_th]:p-3 [&_th]:text-[#41BA7E]
                                [&_blockquote]:my-5 [&_blockquote]:border-l-4 [&_blockquote]:border-[#41BA7E] [&_blockquote]:bg-white/5 [&_blockquote]:p-4">

                                    {!! $job->details !!}

                                </div>

                                <div class="mt-9 rounded-xl border border-[#41BA7E]/30 bg-[#41BA7E]/5 p-5">

                                    <h3 class="text-lg font-bold text-white">Ready to Apply?</h3>

                                    <p class="mt-3 text-sm leading-7 text-gray-400">
                                        Take the next step in your career. Submit your application and become part of our innovative and growing team.
                                    </p>

                                    <a href="{{ route('career.details', $job->id) }}" class="mt-5 inline-flex items-center gap-2 rounded-full bg-[#41BA7E] px-7 py-3 text-sm font-bold text-black transition-all duration-300 hover:bg-red-500 hover:text-white">
                                        <i class="bx bx-send text-xl"></i>
                                        Apply Now
                                    </a>

                                </div>

                            </div>

                            <div class="flex shrink-0 items-center justify-between gap-4 border-t border-white/10 bg-[#151515] px-5 py-4 sm:px-7">

                                <p class="text-xs text-gray-500">Codernetix Careers</p>

                                <button type="button" data-job-close class="rounded-full border border-white/20 px-6 py-2 text-sm font-semibold text-gray-300 transition-colors duration-300 hover:border-red-500 hover:text-red-500">
                                    Close
                                </button>

                            </div>

                        </div>
                    </dialog>

                @empty

                    <div class="rounded-2xl border border-white/10 bg-[#111111] px-6 py-16 text-center shadow-xl">

                        <div class="mx-auto mb-6 flex h-24 w-24 items-center justify-center rounded-full border border-[#41BA7E]/20 bg-[#41BA7E]/10 text-[#41BA7E]">
                            <i class="bx bx-briefcase-alt-2 text-5xl"></i>
                        </div>

                        <h3 class="text-2xl font-bold text-white md:text-3xl">
                            No Open Positions
                        </h3>

                        <p class="mx-auto mt-4 max-w-lg text-sm leading-7 text-gray-400">
                            We currently have no open positions. Please check back later for exciting career opportunities at Codernetix.
                        </p>

                        <a href="{{ url('/') }}" class="mt-7 inline-flex items-center justify-center gap-2 rounded-full bg-[#41BA7E] px-7 py-3 text-sm font-bold text-black transition-all duration-300 hover:-translate-y-1 hover:bg-red-500 hover:text-white">
                            <i class="bx bx-home text-xl"></i>
                            Back to Home
                        </a>

                    </div>

                @endforelse

            </div>

            <div class="mt-14 flex flex-col items-center justify-center gap-3 text-center">

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl border border-red-500/30 bg-red-500/10 text-red-500">
                    <i class="bx bx-envelope text-3xl"></i>
                </div>

                <h3 class="mt-2 text-lg font-semibold text-white">
                    Interested in joining Codernetix?
                </h3>

                <p class="max-w-lg text-sm leading-7 text-gray-400">
                    Explore our current opportunities and take the next step in your career.
                </p>

                <a href="mailto:info@codernetix.com" class="inline-flex items-center gap-2 font-semibold text-[#41BA7E] transition-colors duration-300 hover:text-red-500">
                    Contact Our Team
                    <i class="bx bx-right-arrow-alt text-xl"></i>
                </a>

            </div>

        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const openButtons = document.querySelectorAll('[data-job-open]');
            const dialogs = document.querySelectorAll('#careers dialog');

            openButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const dialog = document.getElementById(button.dataset.jobOpen);

                    if (!dialog || dialog.open) return;

                    dialog.dataset.previousOverflow = document.body.style.overflow;
                    dialog.showModal();
                    document.body.style.overflow = 'hidden';
                });
            });

            dialogs.forEach(dialog => {
                dialog.querySelectorAll('[data-job-close]').forEach(button => {
                    button.addEventListener('click', () => dialog.close());
                });

                dialog.addEventListener('click', event => {
                    if (event.target !== dialog) return;

                    const rect = dialog.getBoundingClientRect();

                    if (
                        event.clientX < rect.left ||
                        event.clientX > rect.right ||
                        event.clientY < rect.top ||
                        event.clientY > rect.bottom
                    ) {
                        dialog.close();
                    }
                });

                dialog.addEventListener('close', () => {
                    document.body.style.overflow = dialog.dataset.previousOverflow || '';
                });
            });
        });
    </script>

@endsection
