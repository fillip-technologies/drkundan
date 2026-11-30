<section class="py-24 bg-white">

    <!-- Decorative background elements -->
    <!-- <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-20 -right-20 w-96 h-96 rounded-full" style="background: radial-gradient(circle, rgba(var(--primary-rgb),0.08) 0%, transparent 70%);"></div>
        <div class="absolute -bottom-20 -left-20 w-96 h-96 rounded-full" style="background: radial-gradient(circle, rgba(var(--secondary-rgb),0.06) 0%, transparent 70%);"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full">
            <svg class="absolute top-10 left-10 opacity-10" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)" stroke-width="0.5">
                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
            </svg>
        </div>
    </div> -->

    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">

            <!-- Left Side - Doctor Profile Card -->
            <div class="relative" data-aos="fade-up">
                <!-- Floating badge -->
                <div
                    class="absolute -top-4 -left-4 z-20 bg-white rounded-2xl shadow-xl px-5 py-2.5 backdrop-blur-sm border border-white/50">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-2 rounded-full animate-pulse" style="background: var(--color-primary);"></div>
                        <span class="text-xs font-semibold tracking-wide" style="color: var(--color-primary);">AVAILABLE
                            FOR CONSULTATION</span>
                    </div>
                </div>

                <!-- Main Image Container with modern frame -->
                <div class="relative">
                    <!-- Gradient outline effect -->
                    <div class="absolute -inset-1 rounded-3xl opacity-30 blur-xl"
                        style="background: var(--gradient-brand);">
                    </div>

                    <div class="relative rounded-3xl overflow-hidden shadow-2xl">
                        <img src="{{ asset('images/dr-kundan.jpeg') }}"
                            alt="Dr. Kundan Kumar - Neurosurgeon" class="w-full h-[480px] object-cover object-top">

                        <!-- Overlay gradient -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent">
                        </div>
                    </div>
                </div>

                <!-- Doctor Info Card Floating -->
                <div
                    class="absolute -bottom-8 left-8 right-8 bg-white rounded-2xl shadow-2xl p-5 backdrop-blur-sm border border-white/50">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-wide"
                                style="color: var(--color-primary);">Senior Consultant</p>
                            <h3 class="text-2xl font-bold mt-1" style="color: var(--color-dark);">Dr. Kundan Kumar</h3>
                            <p class="text-sm text-gray-500 mt-0.5">MBBS, DNB (General Surgery), M.Ch. (Neurosurgery)</p>
                        </div>
                        <div class="w-12 h-12 rounded-full flex items-center justify-center shadow-lg"
                            style="background: var(--gradient-brand);">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Content -->
            <div data-aos="fade-up" data-aos-delay="100">
                <!-- Section Label -->
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full mb-6"
                    style="background: var(--color-soft);">
                    <div class="w-2 h-2 rounded-full" style="background: var(--color-primary);"></div>
                    <span class="text-sm font-semibold uppercase tracking-wider"
                        style="color: var(--color-primary);">Meet Your Doctor</span>
                </div>

                <!-- Heading -->
                <h2 class="text-4xl md:text-5xl font-bold leading-tight mb-5" style="color: var(--color-dark);">
                    Where expertise meets
                    <span class="relative inline-block">
                        compassion
                        <svg class="absolute -bottom-2 left-0 w-full" height="8" viewBox="0 0 200 8" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M1 5.5C40 2.5 160 2.5 199 5.5" stroke="var(--color-primary)" stroke-width="2"
                                stroke-linecap="round" />
                        </svg>
                    </span>
                </h2>

                <p class="text-gray-600 text-lg leading-relaxed mb-8">
                    Dr. Kundan Kumar holds an MBBS from J.J.M. Medical College, a DNB in General Surgery from NBEMS, New Delhi (DM Government Medical College & Hospital, Purulia, W.B.), and an M.Ch. in Neurosurgery from Gajra Raja Medical College.
                </p>

                <!-- Stats Grid -->
                <div class="grid grid-cols-3 gap-4 mb-8">
                    <div class="text-center p-4 rounded-2xl transition-all hover:scale-105"
                        style="background: var(--color-soft);">
                        <div class="text-3xl font-bold" style="color: var(--color-primary);">5,490+</div>
                        <div class="text-xs text-gray-600 mt-1">Patients Treated</div>
                    </div>
                    <div class="text-center p-4 rounded-2xl transition-all hover:scale-105"
                        style="background: var(--color-soft);">
                        <div class="text-3xl font-bold" style="color: var(--color-primary);">11+</div>
                        <div class="text-xs text-gray-600 mt-1">Years Experience</div>
                    </div>
                    <div class="text-center p-4 rounded-2xl transition-all hover:scale-105"
                        style="background: var(--color-soft);">
                        <div class="text-3xl font-bold" style="color: var(--color-primary);">90%</div>
                        <div class="text-xs text-gray-600 mt-1">Improvement Rate</div>
                    </div>
                </div>

                <!-- Key Highlights -->
                <div class="space-y-3 mb-8">
                    <div class="flex items-center gap-3 p-3 rounded-xl transition-all hover:translate-x-1"
                        style="background: rgba(var(--primary-rgb),0.04);">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center"
                            style="background: var(--color-primary);">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="text-gray-700 font-medium">Advanced Minimally Invasive Spine Surgery</span>
                    </div>
                    <div class="flex items-center gap-3 p-3 rounded-xl transition-all hover:translate-x-1"
                        style="background: rgba(var(--secondary-rgb),0.04);">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center"
                            style="background: var(--color-violet);">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="text-gray-700 font-medium">Complex Brain Tumor Surgeries</span>
                    </div>
                    <div class="flex items-center gap-3 p-3 rounded-xl transition-all hover:translate-x-1"
                        style="background: rgba(var(--primary-rgb),0.04);">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center"
                            style="background: var(--color-primary);">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="text-gray-700 font-medium">Complex Brain &amp; Spine Procedures</span>
                    </div>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-wrap gap-4">
                    <a href="javascript:void(0);"
                        class="book_appointment group inline-flex items-center gap-2 px-6 py-3 rounded-xl font-semibold transition-all shadow-lg hover:shadow-xl"
                        style="background: var(--gradient-brand); color: white;">
                        Book Appointment
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                    <a href="#"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-semibold transition-all border-2 hover:shadow-lg"
                        style="border-color: var(--color-primary); color: var(--color-primary); background: white;">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                            </path>
                        </svg>
                        Call Now
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.5;
        }
    }

    .animate-pulse {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    [data-aos] {
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    }
</style>
