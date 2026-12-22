@php
    use Filament\Support\Icons\Heroicon;
@endphp

<div class="campus-sidebar-footer-ctn mt-auto pt-3">
    <div class="campus-sidebar-footer-expanded mx-4 mb-3 rounded-lg border border-(--campus-border) bg-(--campus-surface-subtle) px-3 py-2.5">
        <div class="flex items-center gap-2">
            <x-filament::icon
                :icon="Heroicon::OutlinedCalendarDays"
                class="size-4 shrink-0 text-(--campus-accent)"
            />
            <span class="truncate text-xs font-semibold text-(--campus-ink)">
                Academic Year 2026–2027
            </span>
        </div>
        <p class="mt-1 ps-6 text-[0.6875rem] leading-tight text-(--campus-ink-muted) tabular-nums">
            Active Term: Fall 2026
        </p>
    </div>

    <div
        class="campus-sidebar-footer-compact mb-3 items-center justify-center px-2"
        title="Academic Year 2026–2027 · Fall 2026"
    >
        <span class="inline-flex items-center justify-center rounded-md border border-(--campus-border) bg-(--campus-surface-subtle) px-2 py-1 font-mono text-[0.6875rem] font-semibold text-(--campus-accent) tabular-nums">
            26–27
        </span>
    </div>
</div>
