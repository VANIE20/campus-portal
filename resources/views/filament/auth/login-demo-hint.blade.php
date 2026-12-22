@php
    use Filament\Support\Icons\Heroicon;
@endphp

<div class="mt-6 rounded-lg border border-(--campus-border) bg-(--campus-surface-subtle) px-4 py-3">
    <div class="flex items-center gap-1.5 text-xs font-semibold tracking-[0.08em] text-(--campus-ink-muted) uppercase">
        <x-filament::icon
            :icon="Heroicon::OutlinedKey"
            class="size-3.5 shrink-0 text-(--campus-accent)"
        />
        <span>Registrar Demo Access</span>
    </div>

    <dl class="mt-2.5 space-y-1 text-xs">
        <div class="flex items-center justify-between gap-3">
            <dt class="text-(--campus-ink-muted)">Email:</dt>
            <dd class="font-mono font-medium text-(--campus-ink) select-all">admin@campus.test</dd>
        </div>
        <div class="flex items-center justify-between gap-3">
            <dt class="text-(--campus-ink-muted)">Password:</dt>
            <dd class="font-mono font-medium text-(--campus-ink) select-all">password</dd>
        </div>
    </dl>
</div>
