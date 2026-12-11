<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-4">
            <div class="w-full md:w-1/2 lg:w-1/4 p-4">
                <div class="bg-(--b-background) rounded-2xl p-8 border border-(--b-text)/20">
                    <div class="flex items-start justify-between mb-6">
                        <div class="w-10 h-10 rounded-2xl bg-(--b-accent)/10 flex items-center justify-center">
                            <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2.1946 11.4494C1.35561 10.0351 1.06179 8.36309 1.36831 6.74744C1.67483 5.1318 2.56061 3.68362 3.85932 2.67485C5.15803 1.66607 6.78032 1.1661 8.42158 1.2688C10.0628 1.37151 11.6101 2.06983 12.773 3.23264C13.9358 4.39545 14.6341 5.94275 14.7368 7.58401C14.8395 9.22526 14.3396 10.8476 13.3308 12.1463C12.322 13.445 10.8738 14.3308 9.25821 14.6373C7.64256 14.9438 5.97059 14.65 4.55624 13.811L4.55626 13.811L2.22397 14.4773C2.12747 14.5049 2.02536 14.5062 1.92821 14.481C1.83106 14.4558 1.74242 14.4051 1.67145 14.3342C1.60049 14.2632 1.5498 14.1745 1.52462 14.0774C1.49945 13.9803 1.50071 13.8781 1.52829 13.7816L2.19466 11.4494L2.1946 11.4494Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M5.75 6.59375H10.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M5.75 9.40625H10.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                        @if ($elements['badge'] && filled($data['badge']))
                        <span class="px-3 py-1 rounded-md bg-(--b-accent)/10 text-(--b-accent) text-xs font-bold uppercase">{{ $data['badge'] }}</span>
                        @endif
                    </div>
                    <h1 class="text-(--b-accent) mb-4 text-4xl font-semibold">{{ $data['title'] }}</h1>
                    <div class="flex items-center gap-1">
                        @if ($elements['items'] && filled($data['items']))
                        @foreach ($data['items'] as $item)
                        <p class="text-(--b-text) text-xs font-medium">{{ $item['text'] }}</p>
                        @endforeach
                        @endif
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="6" viewbox="0 0 8 6" fill="none">
                                <path d="M3.7252 5.86379C3.75743 5.90613 3.79898 5.94045 3.84662 5.96408C3.89427 5.98771 3.94671 6 3.99988 6C4.05304 6 4.10549 5.98771 4.15313 5.96408C4.20078 5.94045 4.24233 5.90613 4.27455 5.86379L7.94134 0.522754C7.97571 0.472634 7.99575 0.414068 7.99931 0.353377C8.00286 0.292686 7.9898 0.232175 7.96153 0.178373C7.93326 0.124571 7.89086 0.0795221 7.83889 0.0480871C7.78693 0.0166521 7.72738 2.47717e-05 7.66667 -2.91301e-08L0.333088 -6.70252e-07C0.272378 2.412e-05 0.212828 0.0166514 0.160863 0.0480864C0.108899 0.0795214 0.066494 0.124571 0.0382243 0.178373C0.00995448 0.232175 -0.00310657 0.292686 0.000451105 0.353377C0.00400878 0.414068 0.0240502 0.472633 0.0584121 0.522753L3.7252 5.86379Z" fill="currentColor"></path>
                            </svg>
                        </span>
                        </div>
                </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-4">
                <div class="bg-(--b-background) rounded-2xl p-8 border border-(--b-text)/20">
                    <div class="flex items-start justify-between mb-6">
                        <div class="w-10 h-10 rounded-2xl bg-(--b-accent)/10 flex items-center justify-center">
                            <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M13.5 5H2.5C2.22386 5 2 5.22386 2 5.5V13.5C2 13.7761 2.22386 14 2.5 14H13.5C13.7761 14 14 13.7761 14 13.5V5.5C14 5.22386 13.7761 5 13.5 5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M11 4V3C11 2.73478 10.8736 2.48043 10.6485 2.29289C10.4235 2.10536 10.1183 2 9.8 2H6.2C5.88174 2 5.57652 2.10536 5.35147 2.29289C5.12643 2.48043 5 2.73478 5 3V4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M2 8H14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <span class="px-3 py-1 rounded-md bg-(--b-accent)/10 text-(--b-accent) text-xs font-bold uppercase">{{ $data['subtitle'] }}</span>
                        @endif
                    </div>
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <h1 class="text-(--b-accent) mb-4 text-4xl font-semibold">{{ $data['extra_text'] }}</h1>
                    @endif
                    <div class="flex items-center gap-1">
                        @if ($elements['items_2'] && filled($data['items_2']))
                        @foreach ($data['items_2'] as $item)
                        <p class="text-(--b-text) text-xs font-medium">{{ $item['text'] }}</p>
                        @endforeach
                        @endif
                        <span>
                            <svg width="8" height="6" viewbox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.27461 0.136213C4.24239 0.0938681 4.20084 0.0595451 4.15319 0.0359186C4.10555 0.0122921 4.0531 0 3.99994 0C3.94677 0 3.89433 0.0122921 3.84668 0.0359186C3.79904 0.0595451 3.75749 0.0938681 3.72526 0.136213L0.0584726 5.47725C0.0241109 5.52737 0.00406973 5.58593 0.000511956 5.64662C-0.00304582 5.70731 0.0100149 5.76782 0.0382846 5.82163C0.0665543 5.87543 0.10896 5.92048 0.160924 5.95191C0.212888 5.98335 0.272439 5.99998 0.333149 6L7.66673 6C7.72744 5.99998 7.78699 5.98335 7.83895 5.95191C7.89092 5.92048 7.93332 5.87543 7.96159 5.82163C7.98986 5.76782 8.00292 5.70731 7.99937 5.64662C7.99581 5.58593 7.97577 5.52737 7.94141 5.47725L4.27461 0.136213Z" fill="currentColor"></path>
                            </svg>
                        </span>
                        </div>
                </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-4">
                <div class="bg-(--b-background) rounded-2xl p-8 border border-(--b-text)/20">
                    <div class="flex items-start justify-between mb-6">
                        <div class="w-10 h-10 rounded-2xl bg-(--b-accent)/10 flex items-center justify-center">
                            <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2.1946 11.4494C1.35561 10.0351 1.06179 8.36309 1.36831 6.74744C1.67483 5.1318 2.56061 3.68362 3.85932 2.67485C5.15803 1.66607 6.78032 1.1661 8.42158 1.2688C10.0628 1.37151 11.6101 2.06983 12.773 3.23264C13.9358 4.39545 14.6341 5.94275 14.7368 7.58401C14.8395 9.22526 14.3396 10.8476 13.3308 12.1463C12.322 13.445 10.8738 14.3308 9.25821 14.6373C7.64256 14.9438 5.97059 14.65 4.55624 13.811L4.55626 13.811L2.22397 14.4773C2.12747 14.5049 2.02536 14.5062 1.92821 14.481C1.83106 14.4558 1.74242 14.4051 1.67145 14.3342C1.60049 14.2632 1.5498 14.1745 1.52462 14.0774C1.49945 13.9803 1.50071 13.8781 1.52829 13.7816L2.19466 11.4494L2.1946 11.4494Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M5.75 6.59375H10.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M5.75 9.40625H10.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <span class="px-3 py-1 rounded-md bg-(--b-accent)/10 text-(--b-accent) text-xs font-bold uppercase">{{ $data['extra_text_2'] }}</span>
                        @endif
                    </div>
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <h1 class="text-(--b-accent) mb-4 text-4xl font-semibold">{{ $data['extra_text_3'] }}</h1>
                    @endif
                    <div class="flex items-center gap-1">
                        @if ($elements['items_3'] && filled($data['items_3']))
                        @foreach ($data['items_3'] as $item)
                        <p class="text-(--b-text) text-xs font-medium">{{ $item['text'] }}</p>
                        @endforeach
                        @endif
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="6" viewbox="0 0 8 6" fill="none">
                                <path d="M3.7252 5.86379C3.75743 5.90613 3.79898 5.94045 3.84662 5.96408C3.89427 5.98771 3.94671 6 3.99988 6C4.05304 6 4.10549 5.98771 4.15313 5.96408C4.20078 5.94045 4.24233 5.90613 4.27455 5.86379L7.94134 0.522754C7.97571 0.472634 7.99575 0.414068 7.99931 0.353377C8.00286 0.292686 7.9898 0.232175 7.96153 0.178373C7.93326 0.124571 7.89086 0.0795221 7.83889 0.0480871C7.78693 0.0166521 7.72738 2.47717e-05 7.66667 -2.91301e-08L0.333088 -6.70252e-07C0.272378 2.412e-05 0.212828 0.0166514 0.160863 0.0480864C0.108899 0.0795214 0.066494 0.124571 0.0382243 0.178373C0.00995448 0.232175 -0.00310657 0.292686 0.000451105 0.353377C0.00400878 0.414068 0.0240502 0.472633 0.0584121 0.522753L3.7252 5.86379Z" fill="currentColor"></path>
                            </svg>
                        </span>
                        </div>
                </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/4 p-4">
                <div class="bg-(--b-background) rounded-2xl p-8 border border-(--b-text)/20">
                    <div class="flex items-start justify-between mb-6">
                        <div class="w-10 h-10 rounded-2xl bg-(--b-accent)/10 flex items-center justify-center">
                            <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M13.5 5H2.5C2.22386 5 2 5.22386 2 5.5V13.5C2 13.7761 2.22386 14 2.5 14H13.5C13.7761 14 14 13.7761 14 13.5V5.5C14 5.22386 13.7761 5 13.5 5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M11 4V3C11 2.73478 10.8736 2.48043 10.6485 2.29289C10.4235 2.10536 10.1183 2 9.8 2H6.2C5.88174 2 5.57652 2.10536 5.35147 2.29289C5.12643 2.48043 5 2.73478 5 3V4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M2 8H14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                        <span class="px-3 py-1 rounded-md bg-(--b-accent)/10 text-(--b-accent) text-xs font-bold uppercase">{{ $data['extra_text_4'] }}</span>
                        @endif
                    </div>
                    @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                    <h1 class="text-(--b-accent) mb-4 text-4xl font-semibold">{{ $data['extra_text_5'] }}</h1>
                    @endif
                    <div class="flex items-center gap-1">
                        @if ($elements['items_4'] && filled($data['items_4']))
                        @foreach ($data['items_4'] as $item)
                        <p class="text-(--b-text) text-xs font-medium">{{ $item['text'] }}</p>
                        @endforeach
                        @endif
                        <span>
                            <svg width="8" height="6" viewbox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.27461 0.136213C4.24239 0.0938681 4.20084 0.0595451 4.15319 0.0359186C4.10555 0.0122921 4.0531 0 3.99994 0C3.94677 0 3.89433 0.0122921 3.84668 0.0359186C3.79904 0.0595451 3.75749 0.0938681 3.72526 0.136213L0.0584726 5.47725C0.0241109 5.52737 0.00406973 5.58593 0.000511956 5.64662C-0.00304582 5.70731 0.0100149 5.76782 0.0382846 5.82163C0.0665543 5.87543 0.10896 5.92048 0.160924 5.95191C0.212888 5.98335 0.272439 5.99998 0.333149 6L7.66673 6C7.72744 5.99998 7.78699 5.98335 7.83895 5.95191C7.89092 5.92048 7.93332 5.87543 7.96159 5.82163C7.98986 5.76782 8.00292 5.70731 7.99937 5.64662C7.99581 5.58593 7.97577 5.52737 7.94141 5.47725L4.27461 0.136213Z" fill="currentColor"></path>
                            </svg>
                        </span>
                        </div>
                </div>
            </div>
        </div>
    </div>
</div>
