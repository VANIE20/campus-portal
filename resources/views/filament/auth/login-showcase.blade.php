@php
    $activeDepartments = (int) ($activeDepartments ?? 0);
    $publishedCourses = (int) ($publishedCourses ?? 0);
    $activeStudents = (int) ($activeStudents ?? 0);
    $hasCampusMetrics = ($activeDepartments + $publishedCourses + $activeStudents) > 0;
@endphp

<aside class="campus-login-showcase" aria-label="Campus Portal Overview">
    <div class="campus-login-showcase-inner">
        <header class="flex items-center justify-between gap-4 border-b border-white/12 pb-5">
            @include('filament.brand.logo', ['inverted' => true])

            <span class="inline-flex items-center rounded-md border border-white/15 bg-white/5 px-2.5 py-1 text-[0.6875rem] font-semibold tracking-[0.06em] text-[#c2d8dc] uppercase tabular-nums">
                Academic Year 2026–2027
            </span>
        </header>

        <div class="my-auto py-10">
            <p class="font-sans text-xs font-semibold tracking-[0.12em] text-[#7dd3c8] uppercase">
                Institutional Registry
            </p>
            <h2 class="campus-login-title mt-4">
                Academic records, courses, and rosters in one quiet ledger.
            </h2>
            <p class="mt-5 max-w-[38ch] text-[0.9375rem] leading-relaxed text-[#c2d8dc]">
                Centralized registrar workspace for department catalogs, faculty assignments, and semester enrollment oversight.
            </p>
        </div>

        <footer class="border-t border-white/12 pt-6">
            @if ($hasCampusMetrics)
                <dl class="grid grid-cols-3 divide-x divide-white/12">
                    <div class="pe-4">
                        <dt class="text-[0.6875rem] font-semibold tracking-[0.08em] text-[#9ec0c7] uppercase">
                            Active Departments
                        </dt>
                        <dd class="mt-1.5 font-serif text-3xl font-medium tracking-tight text-[#f8fafc] tabular-nums">
                            {{ number_format($activeDepartments) }}
                        </dd>
                    </div>

                    <div class="px-4">
                        <dt class="text-[0.6875rem] font-semibold tracking-[0.08em] text-[#9ec0c7] uppercase">
                            Published Courses
                        </dt>
                        <dd class="mt-1.5 font-serif text-3xl font-medium tracking-tight text-[#f8fafc] tabular-nums">
                            {{ number_format($publishedCourses) }}
                        </dd>
                    </div>

                    <div class="ps-4">
                        <dt class="text-[0.6875rem] font-semibold tracking-[0.08em] text-[#9ec0c7] uppercase">
                            Active Students
                        </dt>
                        <dd class="mt-1.5 font-serif text-3xl font-medium tracking-tight text-[#f8fafc] tabular-nums">
                            {{ number_format($activeStudents) }}
                        </dd>
                    </div>
                </dl>
            @else
                <p class="text-sm font-medium text-[#9ec0c7]">
                    Ready for initial term setup
                </p>
            @endif
        </footer>
    </div>
</aside>
