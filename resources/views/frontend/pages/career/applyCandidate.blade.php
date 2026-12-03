@extends('frontend.app')
@section('content')

    <section class="relative isolate z-10 overflow-hidden bg-transparent py-28 lg:py-36">
        <div class="pointer-events-none absolute -left-32 top-20 h-80 w-80 rounded-full bg-red-600/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-32 bottom-0 h-80 w-80 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>

        <div class="relative mx-auto container px-5 lg:px-8">

            <div class="animate__animated animate__fadeInUp mx-auto mb-12 max-w-3xl text-center">
                <div class="mb-4 flex items-center justify-center gap-3">
                    <span class="h-[2px] w-9 bg-red-500"></span>
                    <span class="text-lg font-semibold text-[#41BA7E]">Career Opportunity</span>
                    <span class="h-[2px] w-9 bg-[#41BA7E]"></span>
                </div>

                <h1 class="text-3xl font-bold text-white md:text-4xl lg:text-5xl">
                     <span class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-transparent">Job Details & Application</span>
                </h1>

                <p class="mx-auto mt-5 max-w-2xl text-base leading-7 text-gray-400">
                    Explore the opportunity and submit your application to become part of the Codernetix team.
                </p>
            </div>

            <div class="mb-8 flex flex-wrap items-center gap-2 text-sm text-gray-400">
                <a href="{{ url('/') }}" class="transition-colors hover:text-[#41BA7E]">Home</a>
                <i class="bx bx-chevron-right text-lg"></i>
                <a href="{{ route('career') }}" class="transition-colors hover:text-[#41BA7E]">Career</a>
                <i class="bx bx-chevron-right text-lg"></i>
                <span class="text-[#41BA7E]">{{ $job->title }}</span>
            </div>

            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">

                <article class="animate__animated animate__fadeInLeft min-w-0 rounded-2xl border border-[#41BA7E]/25 bg-[#111111] p-6 shadow-[0_0_30px_rgba(65,186,126,0.07)] sm:p-8 lg:col-span-8">

                    <div class="border-b border-white/10 pb-7">

                        <div class="mb-5 flex flex-wrap items-center gap-3">
                            <span class="inline-flex items-center gap-2 rounded-full border border-[#41BA7E]/30 bg-[#41BA7E]/10 px-4 py-1.5 text-xs font-semibold text-[#41BA7E]">
                                <span class="h-2 w-2 rounded-full bg-[#41BA7E]"></span>
                                Career Opportunity
                            </span>

                            @if(!empty($job->type))
                                <span class="rounded-full border border-red-500/30 bg-red-500/10 px-4 py-1.5 text-xs font-semibold text-red-400">
                                    {{ $job->type }}
                                </span>
                            @endif
                        </div>

                        <h2 class="bg-gradient-to-r from-red-500 to-[#41BA7E] bg-clip-text text-2xl font-extrabold leading-tight text-transparent md:text-3xl lg:text-4xl">
                            {{ $job->title }}
                        </h2>

                        @if(!empty($job->subtitle))
                            <p class="mt-3 text-base text-gray-400">
                                {{ $job->subtitle }}
                            </p>
                        @endif

                        <div class="mt-6 flex flex-wrap gap-x-6 gap-y-4 text-sm text-gray-400">

                            @if(!empty($job->type))
                                <span class="inline-flex items-center gap-2">
                                    <i class="bx bx-briefcase text-xl text-[#41BA7E]"></i>
                                    {{ $job->type }}
                                </span>
                            @endif

                            @if(!empty($job->location))
                                <span class="inline-flex items-center gap-2">
                                    <i class="bx bx-map text-xl text-red-500"></i>
                                    {{ $job->location }}
                                </span>
                            @endif

                            @if(!empty($job->duration))
                                <span class="inline-flex items-center gap-2">
                                    <i class="bx bx-time-five text-xl text-[#41BA7E]"></i>
                                    {{ $job->duration }}
                                </span>
                            @endif

                            @if(!empty($job->work_type))
                                <span class="inline-flex items-center gap-2">
                                    <i class="bx bx-laptop text-xl text-red-500"></i>
                                    {{ $job->work_type }}
                                </span>
                            @endif

                            <span class="inline-flex items-center gap-2">
                                <i class="bx bx-calendar text-xl text-[#41BA7E]"></i>
                                Published: {{ date('d M, Y', strtotime($job->created_at)) }}
                            </span>

                        </div>

                        @if(!empty($job->deadline))
                            <div class="mt-5 inline-flex flex-wrap items-center gap-2 rounded-lg border border-red-500/20 bg-red-500/5 px-4 py-3 text-sm">
                                <i class="bx bx-calendar-exclamation text-xl text-red-500"></i>
                                <span class="text-gray-400">Application Deadline:</span>
                                <span class="font-semibold text-red-400">
                                    {{ date('d M, Y', strtotime($job->deadline)) }}
                                </span>
                            </div>
                        @endif

                    </div>

                    <div class="py-8">

                        <div class="mb-7 flex items-center gap-3">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#41BA7E]/10 text-[#41BA7E]">
                                <i class="bx bx-file text-2xl"></i>
                            </span>

                            <h3 class="text-xl font-bold text-white md:text-2xl">
                                Job <span class="text-[#41BA7E]">Description</span>
                            </h3>
                        </div>

                        <div class="min-w-0 break-words text-sm leading-8 text-gray-300
                            [&_h1]:mb-5 [&_h1]:mt-8 [&_h1]:text-3xl [&_h1]:font-extrabold [&_h1]:text-[#41BA7E]
                            [&_h2]:mb-4 [&_h2]:mt-8 [&_h2]:text-2xl [&_h2]:font-bold [&_h2]:text-[#41BA7E]
                            [&_h3]:mb-4 [&_h3]:mt-7 [&_h3]:border-l-4 [&_h3]:border-red-500 [&_h3]:pl-3 [&_h3]:text-xl [&_h3]:font-bold [&_h3]:text-white
                            [&_h4]:mb-3 [&_h4]:mt-6 [&_h4]:text-lg [&_h4]:font-bold [&_h4]:text-[#41BA7E]
                            [&_h5]:mb-3 [&_h5]:mt-5 [&_h5]:font-bold [&_h5]:text-white
                            [&_h6]:mb-3 [&_h6]:mt-5 [&_h6]:font-bold [&_h6]:text-white
                            [&_p]:mb-4 [&_p]:leading-8
                            [&_ul]:my-5 [&_ul]:list-disc [&_ul]:space-y-3 [&_ul]:pl-6
                            [&_ol]:my-5 [&_ol]:list-decimal [&_ol]:space-y-3 [&_ol]:pl-6
                            [&_li]:pl-1 [&_li::marker]:font-bold [&_li::marker]:text-[#41BA7E]
                            [&_strong]:font-semibold [&_strong]:text-white
                            [&_b]:font-semibold [&_b]:text-white
                            [&_hr]:my-8 [&_hr]:border-white/10
                            [&_a]:font-medium [&_a]:text-[#41BA7E] [&_a]:underline [&_a:hover]:text-red-500
                            [&_img]:my-6 [&_img]:h-auto [&_img]:max-w-full [&_img]:rounded-xl
                            [&_table]:my-6 [&_table]:block [&_table]:w-full [&_table]:overflow-x-auto [&_table]:border-collapse
                            [&_td]:border [&_td]:border-white/10 [&_td]:p-3
                            [&_th]:border [&_th]:border-white/10 [&_th]:bg-[#41BA7E]/10 [&_th]:p-3 [&_th]:text-[#41BA7E]
                            [&_blockquote]:my-6 [&_blockquote]:rounded-r-xl [&_blockquote]:border-l-4 [&_blockquote]:border-[#41BA7E] [&_blockquote]:bg-white/5 [&_blockquote]:p-5
                            [&>*:first-child]:mt-0 [&>*:last-child]:mb-0">

                            {!! $job->details !!}

                        </div>

                    </div>

                    <div class="rounded-xl border border-[#41BA7E]/20 bg-gradient-to-r from-[#41BA7E]/10 to-red-500/5 p-6">

                        <h3 class="text-xl font-bold text-white">
                            Ready to <span class="text-[#41BA7E]">Join Our Team?</span>
                        </h3>

                        <p class="mt-3 text-sm leading-7 text-gray-400">
                            Take the next step in your professional journey. Submit your application and become part of an innovative and growing team.
                        </p>

                        <a href="#applicationForm" class="mt-5 inline-flex items-center gap-2 rounded-full bg-[#41BA7E] px-6 py-3 text-sm font-bold text-black transition-all duration-300 hover:bg-red-500 hover:text-white">
                            Apply Now
                            <i class="bx bx-right-arrow-alt text-xl"></i>
                        </a>

                    </div>

                </article>

                <aside id="applicationForm" class="animate__animated animate__fadeInRight min-w-0 scroll-mt-24 lg:col-span-4">

                    <div class="rounded-2xl border border-[#41BA7E]/30 bg-[#111111] p-6 shadow-[0_0_30px_rgba(65,186,126,0.1)] sm:p-7">

                        <div class="mb-7 flex items-center gap-4">

                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#41BA7E]/10 text-[#41BA7E]">
                                <i class="bx bx-user-plus text-3xl"></i>
                            </div>

                            <div>
                                <h2 class="text-2xl font-bold text-white">
                                    Apply <span class="text-[#41BA7E]">Now</span>
                                </h2>
                                <p class="mt-1 text-xs text-gray-400">Submit your job application</p>
                            </div>

                        </div>

                        <div class="mb-6 rounded-xl border border-[#41BA7E]/20 bg-[#41BA7E]/5 p-4">
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                Applying For
                            </p>
                            <h3 class="mt-2 text-sm font-bold text-[#41BA7E]">
                                {{ $job->title }}
                            </h3>
                        </div>

                        @if(session('success'))
                            <div role="status" class="mb-5 rounded-xl border border-[#41BA7E]/30 bg-[#41BA7E]/10 p-4 text-sm text-[#41BA7E]">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div role="alert" class="mb-5 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-400">
                                {{ session('error') }}
                            </div>
                        @endif

                        <form action="{{ route('apply.candidate.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">

                            @csrf

                            <input type="hidden" name="job_id" value="{{ $job->id }}">

                            <div>
                                <label for="name" class="mb-2 block text-sm font-medium text-gray-400">
                                    Full Name <span class="text-red-500">*</span>
                                </label>

                                <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="Enter your full name" required class="w-full rounded-xl border border-white/10 bg-[#191919] px-4 py-3 text-sm text-white outline-none transition-all placeholder:text-gray-500 focus:border-[#41BA7E] focus:ring-1 focus:ring-[#41BA7E]">

                                @error('name')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="mb-2 block text-sm font-medium text-gray-400">
                                    Email <span class="text-red-500">*</span>
                                </label>

                                <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="Enter your email" required class="w-full rounded-xl border border-white/10 bg-[#191919] px-4 py-3 text-sm text-white outline-none transition-all placeholder:text-gray-500 focus:border-[#41BA7E] focus:ring-1 focus:ring-[#41BA7E]">

                                @error('email')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="mb-2 block text-sm font-medium text-gray-400">
                                    Phone <span class="text-red-500">*</span>
                                </label>

                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="+880 1XXXXXXXXX" required class="w-full rounded-xl border border-white/10 bg-[#191919] px-4 py-3 text-sm text-white outline-none transition-all placeholder:text-gray-500 focus:border-[#41BA7E] focus:ring-1 focus:ring-[#41BA7E]">

                                @error('phone')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="address" class="mb-2 block text-sm font-medium text-gray-400">
                                    Address <span class="text-red-500">*</span>
                                </label>

                                <textarea id="address" name="address" rows="3" autocomplete="street-address" placeholder="Enter your address" required class="w-full resize-y rounded-xl border border-white/10 bg-[#191919] px-4 py-3 text-sm text-white outline-none transition-all placeholder:text-gray-500 focus:border-[#41BA7E] focus:ring-1 focus:ring-[#41BA7E]">{{ old('address') }}</textarea>

                                @error('address')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="join_type" class="mb-2 block text-sm font-medium text-gray-400">
                                    Joining Type <span class="text-red-500">*</span>
                                </label>

                                <div class="relative">
                                    <select name="join_type" id="join_type" required class="w-full appearance-none rounded-xl border border-white/10 bg-[#191919] py-3 pl-4 pr-10 text-sm text-white outline-none transition-all focus:border-[#41BA7E] focus:ring-1 focus:ring-[#41BA7E]">

                                        <option value="Commission Based" @selected(old('join_type', 'Commission Based') === 'Commission Based')>
                                            Full Time (Commission Based)
                                        </option>

                                        <option value="Full Time" @selected(old('join_type') === 'Full Time')>
                                            Full Time (Salary Based)
                                        </option>

                                    </select>

                                    <i class="bx bx-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xl text-[#41BA7E]"></i>
                                </div>

                                @error('join_type')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div id="salary_field" @class(['hidden' => old('join_type') !== 'Full Time'])>

                                <label for="expected_salary" class="mb-2 block text-sm font-medium text-gray-400">
                                    Expected Salary (BDT)
                                </label>

                                <div class="relative">
                                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 font-semibold text-[#41BA7E]">৳</span>

                                    <input type="number" id="expected_salary" name="expected_salary" value="{{ old('expected_salary') }}" min="0" step="1" placeholder="Enter expected salary" @disabled(old('join_type') !== 'Full Time') class="w-full rounded-xl border border-white/10 bg-[#191919] py-3 pl-10 pr-4 text-sm text-white outline-none transition-all placeholder:text-gray-500 focus:border-[#41BA7E] focus:ring-1 focus:ring-[#41BA7E]">
                                </div>

                                @error('expected_salary')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror

                            </div>

                            <div>

                                <label for="cv_or_resume" class="mb-2 block text-sm font-medium text-gray-400">
                                    CV / Resume <span class="text-red-500">*</span>
                                </label>

                                <div class="rounded-xl border border-dashed border-[#41BA7E]/30 bg-[#41BA7E]/5 p-4 transition-colors hover:border-[#41BA7E]">

                                    <div class="mb-3 flex items-center gap-3">
                                        <i class="bx bx-cloud-upload text-3xl text-[#41BA7E]"></i>

                                        <div>
                                            <p class="text-sm font-semibold text-white">Upload your resume</p>
                                            <p class="mt-1 text-xs text-gray-500">PDF, DOC or DOCX</p>
                                        </div>
                                    </div>

                                    <input type="file" id="cv_or_resume" name="cv_or_resume" accept=".pdf,.doc,.docx" required class="w-full min-w-0 cursor-pointer rounded-lg border border-white/10 bg-[#191919] p-2 text-xs text-gray-400 file:mr-3 file:cursor-pointer file:rounded-md file:border-0 file:bg-[#41BA7E] file:px-3 file:py-2 file:font-semibold file:text-black hover:file:bg-red-500 hover:file:text-white">

                                </div>

                                @error('cv_or_resume')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror

                            </div>

                            <div>

                                <label for="github_link" class="mb-2 block text-sm font-medium text-gray-400">
                                    GitHub Profile
                                </label>

                                <div class="relative">

                                    <i class="bx bxl-github pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-xl text-[#41BA7E]"></i>

                                    <input type="url" id="github_link" name="github_link" value="{{ old('github_link') }}" placeholder="https://github.com/username" class="w-full rounded-xl border border-white/10 bg-[#191919] py-3 pl-11 pr-4 text-sm text-white outline-none transition-all placeholder:text-gray-500 focus:border-[#41BA7E] focus:ring-1 focus:ring-[#41BA7E]">

                                </div>

                                @error('github_link')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror

                            </div>

                            <div>

                                <label for="linkedin_link" class="mb-2 block text-sm font-medium text-gray-400">
                                    LinkedIn Profile
                                </label>

                                <div class="relative">

                                    <i class="bx bxl-linkedin pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-xl text-[#41BA7E]"></i>

                                    <input type="url" id="linkedin_link" name="linkedin_link" value="{{ old('linkedin_link') }}" placeholder="https://linkedin.com/in/username" class="w-full rounded-xl border border-white/10 bg-[#191919] py-3 pl-11 pr-4 text-sm text-white outline-none transition-all placeholder:text-gray-500 focus:border-[#41BA7E] focus:ring-1 focus:ring-[#41BA7E]">

                                </div>

                                @error('linkedin_link')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror

                            </div>

                            <div>

                                <label for="portfolio_link" class="mb-2 block text-sm font-medium text-gray-400">
                                    Portfolio Website
                                </label>

                                <div class="relative">

                                    <i class="bx bx-globe pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-xl text-[#41BA7E]"></i>

                                    <input type="url" id="portfolio_link" name="portfolio_link" value="{{ old('portfolio_link') }}" placeholder="https://yourportfolio.com" class="w-full rounded-xl border border-white/10 bg-[#191919] py-3 pl-11 pr-4 text-sm text-white outline-none transition-all placeholder:text-gray-500 focus:border-[#41BA7E] focus:ring-1 focus:ring-[#41BA7E]">

                                </div>

                                @error('portfolio_link')
                                <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                                @enderror

                            </div>

                            <button type="submit" class="group flex w-full items-center justify-center gap-3 rounded-xl bg-[#41BA7E] px-6 py-4 text-sm font-bold text-black transition-all duration-300 hover:-translate-y-1 hover:bg-red-500 hover:text-white hover:shadow-[0_0_25px_rgba(239,68,68,0.25)]">
                                Submit Application
                                <i class="bx bx-send text-xl transition-transform duration-300 group-hover:translate-x-1"></i>
                            </button>

                            <p class="text-center text-xs leading-6 text-gray-500">
                                Please ensure all information is accurate before submitting your application.
                            </p>

                        </form>

                    </div>

                </aside>

            </div>

        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const joinType = document.getElementById('join_type');
            const salaryField = document.getElementById('salary_field');
            const salaryInput = document.getElementById('expected_salary');

            if (!joinType || !salaryField || !salaryInput) return;

            const toggleSalaryField = () => {
                const isSalaryBased = joinType.value === 'Full Time';

                salaryField.classList.toggle('hidden', !isSalaryBased);
                salaryInput.disabled = !isSalaryBased;
            };

            toggleSalaryField();

            joinType.addEventListener('change', toggleSalaryField);
        });
    </script>

@endsection
