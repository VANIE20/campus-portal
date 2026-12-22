<x-filament-widgets::widget>
    <section
        aria-label="Registrar Workspace Overview"
        class="campus-welcome-card relative overflow-hidden rounded-xl border border-(--campus-border) border-t-2 border-t-(--campus-accent) bg-(--campus-surface) px-6 py-5 shadow-(--campus-shadow-card)"
    >
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 text-xs font-medium text-(--campus-ink-muted)">
                    <span class="inline-flex items-center rounded-md bg-(--campus-accent-soft) px-2.5 py-0.5 font-semibold text-(--campus-accent) tabular-nums">
                        {{ $termLabel }}
                    </span>
                    <span class="tabular-nums">{{ $dateLabel }}</span>
                </div>

                <h2 class="campus-welcome-heading mt-2 font-serif text-2xl font-medium tracking-[-0.02em] text-(--campus-ink)">
                    {{ $greeting }}
                </h2>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @foreach ($actions as $action)
                    <a
                        href="{{ $action['url'] }}"
                        @class([
                            'inline-flex min-h-[44px] sm:min-h-[40px] items-center justify-center gap-1.5 rounded-lg px-3.5 py-2 text-sm font-medium transition-colors duration-150 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-(--campus-accent)',
                            'campus-welcome-primary-btn' => $action['primary'],
                            'campus-welcome-secondary-btn' => ! $action['primary'],
                        ])
                    >
                        <x-filament::icon
                            :icon="$action['icon']"
                            class="size-4 shrink-0"
                        />
                        <span>{{ $action['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</x-filament-widgets::widget>
