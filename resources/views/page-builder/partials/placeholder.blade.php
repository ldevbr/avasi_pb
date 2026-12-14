{{--
    Placeholder drawn in the block colors (see .pb-placeholder in site.css)
    while no picture was uploaded: a landscape for photos, a person for
    avatars and a generic mark for logos. Scales to any frame.
--}}
<span class="pb-placeholder" aria-hidden="true">
    @switch($role ?? 'photo')
        @case('avatar')
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid slice" class="size-full">
                <rect width="100" height="100" fill="var(--pb-ph-1)" />
                <circle cx="50" cy="40" r="17" fill="var(--pb-ph-3)" />
                <path d="M16 100c2-20 16-32 34-32s32 12 34 32Z" fill="var(--pb-ph-3)" />
            </svg>
            @break
        @case('logo')
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 120 40" preserveAspectRatio="xMidYMid meet" class="size-full">
                <rect x="4" y="8" width="24" height="24" rx="7" fill="var(--pb-ph-3)" />
                <rect x="36" y="13" width="56" height="6" rx="3" fill="var(--pb-ph-3)" />
                <rect x="36" y="23" width="38" height="5" rx="2.5" fill="var(--pb-ph-2)" />
            </svg>
            @break
        @default
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice" class="size-full">
                <rect width="400" height="300" fill="var(--pb-ph-0)" />
                <circle cx="292" cy="86" r="30" fill="var(--pb-ph-2)" />
                <path d="M0 300V214l88-70 74 62 58-44 180 120v18Z" fill="var(--pb-ph-1)" />
                <path d="M0 300v-46l118-62 128 70 154-44v82Z" fill="var(--pb-ph-2)" />
            </svg>
    @endswitch
</span>
