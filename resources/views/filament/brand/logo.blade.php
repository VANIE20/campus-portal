@php
    $isDark = (bool) ($dark ?? false);
    $isInverted = (bool) ($inverted ?? false);

    $shieldFill = ($isDark || $isInverted) ? '#134e4a' : '#0f766e';
    $shieldStroke = $isInverted ? '#7dd3c8' : ($isDark ? '#2dd4bf' : '#0d5f59');
    $innerStroke = ($isDark || $isInverted) ? '#f0fdfa' : '#f8fafc';
    $sealFill = ($isDark || $isInverted) ? '#5eead4' : '#ccfbf1';

    $titleColor = ($isDark || $isInverted) ? 'text-[#f8fafc]' : 'text-[#0f172a]';
    $subtitleColor = $isInverted ? 'text-[#9ec0c7]' : ($isDark ? 'text-[#94a3b8]' : 'text-[#475569]');
@endphp

<div class="inline-flex items-center gap-2.5 whitespace-nowrap select-none">
    <svg
        width="32"
        height="32"
        viewBox="0 0 32 32"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
        aria-hidden="true"
        class="size-8 shrink-0"
    >
        <path
            d="M16 2.75L26.5 6.5V15.5C26.5 22.15 21.85 27.15 16 29.25C10.15 27.15 5.5 22.15 5.5 15.5V6.5L16 2.75Z"
            fill="{{ $shieldFill }}"
            stroke="{{ $shieldStroke }}"
            stroke-width="1.25"
        />
        <path
            d="M10.5 11.75H14.5C15.3284 11.75 16 12.4216 16 13.25V21.25C16 20.4216 15.3284 19.75 14.5 19.75H10.5V11.75Z"
            stroke="{{ $innerStroke }}"
            stroke-width="1.4"
            stroke-linejoin="round"
        />
        <path
            d="M21.5 11.75H17.5C16.6716 11.75 16 12.4216 16 13.25V21.25C16 20.4216 16.6716 19.75 17.5 19.75H21.5V11.75Z"
            stroke="{{ $innerStroke }}"
            stroke-width="1.4"
            stroke-linejoin="round"
        />
        <circle cx="16" cy="8.25" r="1.35" fill="{{ $sealFill }}" />
    </svg>

    <span class="flex flex-col leading-none">
        <span class="font-serif text-[1.0625rem] font-semibold tracking-[-0.015em] leading-tight {{ $titleColor }}">
            Campus Portal
        </span>
        <span class="mt-0.5 font-sans text-[0.625rem] font-semibold uppercase tracking-[0.12em] leading-none {{ $subtitleColor }}">
            REGISTRAR OFFICE
        </span>
    </span>
</div>
