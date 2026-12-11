<div class="overflow-x-clip">
    <div class="container mx-auto px-4">
        <div class="mb-20 max-w-3xl mx-auto text-center">
            @if ($elements['image'])
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mb-6 h-9 mx-auto', 'placeholderClass' => 'mb-6 h-9 mx-auto w-full'])
            @endif
            <h2 class="mb-10 font-heading text-4xl md:text-5xl font-bold text-center text-(--b-heading)">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="mb-7 text-(--b-heading) text-xl font-medium leading-relaxed">{{ $data['subtitle'] }}</p>
            @endif
            <div class="flex flex-wrap justify-center items-center -m-2 mb-20">
                @if ($elements['avatars'] && filled($data['avatars']))
                <div class="flex p-2">
                    @foreach ($data['avatars'] as $item)
                    <div class="w-auto">
                        @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'h-9 mx-auto', 'placeholderClass' => 'h-9 mx-auto size-10 rounded-full'])
                    </div>
                    @endforeach
                    </div>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <span class="p-2 text-sm text-(--b-text) font-medium">{{ $data['extra_text'] }}</span>
                @endif
            </div>
            <div class="relative p-1.5 max-w-sm mx-auto border border-(--b-text)/20 rounded-full transition duration-200">
                <div class="flex">
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn flex justify-center text-center w-full py-4 px-6 font-semibold'])
                    @if ($elements['secondary_button'])
                    @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'flex justify-center text-center w-full py-4 px-6 font-semibold text-(--b-text) hover:text-(--b-heading) focus:text-(--b-heading) rounded-full transition duration-200'])
                    @endif
                </div>
            </div>
        </div>
        <div class="flex flex-wrap -m-5">
            <div class="w-full md:w-1/3 p-5">
                <div class="p-px bg-gradient-white overflow-hidden rounded-3xl">
                    <div class="relative">
                        <div class="relative z-10 pt-14 px-10 pb-10 h-full">
                            <div class="flex flex-col justify-between h-full">
                                <div class="w-full">
                                    @if ($elements['note'] && filled($data['note']))
                                    <h3 class="mb-1 font-heading text-3xl font-bold text-(--b-heading)">{{ $data['note'] }}</h3>
                                    @endif
                                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                                    <p class="mb-4 text-lg text-(--b-text) font-medium">{{ $data['extra_text_2'] }}</p>
                                    @endif
                                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                                    <div class="mb-10 pb-10 border-b border-(--b-text)/20">{{ $data['extra_text_3'] }}</div>
                                    @endif
                                    <div class="flex flex-wrap items-center justify-between -m-2 mb-6">
                                        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                                        <div class="w-auto p-2">
                                            <h3 class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['extra_text_4'] }}</h3>
                                        </div>
                                        @endif
                                        @if ($elements['link'])
                                        <div class="w-auto p-2">
                                            <x-pb::button :pb="$pb" :button="$data['link']" class="flex items-center text-(--b-text) hover:text-(--b-text)"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none"><path d="M6.51348 1.71443C6.4457 1.78417 6.39189 1.86715 6.35518 1.95857C6.31846 2.04999 6.29956 2.14804 6.29956 2.24708C6.29956 2.34612 6.31846 2.44417 6.35518 2.53559C6.39189 2.62701 6.4457 2.70999 6.51348 2.77973L8.89286 5.24793L1.66071 5.24793C1.46891 5.24793 1.28495 5.32697 1.14932 5.46766C1.0137 5.60835 0.9375 5.79917 0.9375 5.99814C0.9375 6.19711 1.0137 6.38793 1.14932 6.52862C1.28495 6.66931 1.46891 6.74835 1.66071 6.74835L8.89286 6.74835L6.51348 9.21654C6.4457 9.28629 6.39189 9.36926 6.35518 9.46068C6.31846 9.5521 6.29956 9.65016 6.29956 9.74919C6.29956 9.84823 6.31846 9.94629 6.35518 10.0377C6.39189 10.1291 6.4457 10.2121 6.51348 10.2818C6.64899 10.4216 6.83229 10.5 7.02335 10.5C7.21441 10.5 7.39771 10.4216 7.53322 10.2818L10.6358 7.05593C10.9074 6.77584 11.0609 6.39543 11.0625 5.99814C11.059 5.60345 10.9057 5.22609 10.6358 4.94784L7.53322 1.72193C7.39867 1.5812 7.21591 1.50142 7.02484 1.50002C6.83378 1.49861 6.64994 1.5757 6.51348 1.71443Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
                                        </div>
                                        @endif
                                    </div>
                                    <ul class="mb-14">
                                        @if ($elements['items'] && filled($data['items']))
                                        @foreach ($data['items'] as $item)
                                        <li class="flex items-center -m-2 mb-2">
                                            <div class="w-auto p-2">
                                                <div class="flex items-center justify-center w-7 h-7 bg-(--b-accent) rounded-full">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none">
                                                        <path d="M3.87459 10.3313C3.53396 10.3315 3.20728 10.1961 2.96662 9.95501L0.22153 7.21093C-0.0738435 6.91546 -0.0738435 6.43651 0.22153 6.14104C0.516999 5.84567 0.995953 5.84567 1.29142 6.14104L3.87459 8.72422L10.7086 1.89023C11.004 1.59486 11.483 1.59486 11.7785 1.89023C12.0738 2.1857 12.0738 2.66465 11.7785 2.96012L4.78256 9.95501C4.5419 10.1961 4.21523 10.3315 3.87459 10.3313Z" fill="white"></path>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="w-auto p-2">
                                                <span class="text-lg font-medium text-(--b-heading)">{{ $item['text'] }}</span>
                                            </div>
                                        </li>
                                        @endforeach
                                        @endif
                                        <li class="flex items-center -m-2 mb-2">
                                            <div class="w-auto p-2">
                                                <div class="flex items-center justify-center w-7 h-7 bg-(--b-accent) rounded-full">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none">
                                                        <path d="M3.87459 10.3313C3.53396 10.3315 3.20728 10.1961 2.96662 9.95501L0.22153 7.21093C-0.0738435 6.91546 -0.0738435 6.43651 0.22153 6.14104C0.516999 5.84567 0.995953 5.84567 1.29142 6.14104L3.87459 8.72422L10.7086 1.89023C11.004 1.59486 11.483 1.59486 11.7785 1.89023C12.0738 2.1857 12.0738 2.66465 11.7785 2.96012L4.78256 9.95501C4.5419 10.1961 4.21523 10.3315 3.87459 10.3313Z" fill="white"></path>
                                                    </svg>
                                                </div>
                                            </div>
                                            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                                            <div class="w-auto p-2">
                                                <span class="text-lg font-medium text-(--b-heading)">{{ $data['extra_text_5'] }}</span>
                                            </div>
                                            @endif
                                        </li>
                                        </ul>
                                </div>
                                @if ($elements['link_2'])
                                <div class="w-full">
                                    @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-18 p-8 px-10 font-semibold border'])
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/3 p-5">
                <div class="p-px bg-gradient-white overflow-hidden rounded-3xl">
                    <div class="relative">
                        <div class="relative z-10 pt-7 px-10 pb-10 h-full">
                            <div class="flex flex-col justify-between h-full">
                                <div class="w-full">
                                    @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                                    <span class="mb-2 inline-block font-medium text-(--b-accent)">{{ $data['extra_text_6'] }}</span>
                                    @endif
                                    @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                                    <h3 class="mb-1 font-heading text-3xl font-bold text-(--b-heading)">{{ $data['extra_text_7'] }}</h3>
                                    @endif
                                    @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                                    <p class="mb-4 text-lg text-(--b-text) font-medium">{{ $data['extra_text_8'] }}</p>
                                    @endif
                                    <div class="mb-10 pb-10 border-b border-(--b-text)/20">
                                        @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                                        <span class="text-4xl font-medium text-(--b-heading)">{{ $data['extra_text_9'] }}</span>
                                        @endif
                                        @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
                                        <span class="hidden text-4xl font-medium text-(--b-heading)">{{ $data['extra_text_10'] }}</span>
                                        @endif
                                        @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
                                        <span class="text-(--b-text) font-medium">{{ $data['extra_text_11'] }}</span>
                                        @endif
                                        @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
                                        <span class="hidden text-(--b-text) font-medium">{{ $data['extra_text_12'] }}</span>
                                        @endif
                                    </div>
                                    <div class="flex flex-wrap items-center justify-between -m-2 mb-6">
                                        @if ($elements['extra_text_13'] && filled($data['extra_text_13']))
                                        <div class="w-auto p-2">
                                            <h3 class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['extra_text_13'] }}</h3>
                                        </div>
                                        @endif
                                        @if ($elements['link_3'])
                                        <div class="w-auto p-2">
                                            <x-pb::button :pb="$pb" :button="$data['link_3']" class="flex items-center text-(--b-text) hover:text-(--b-text)"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none"><path d="M6.51348 1.71443C6.4457 1.78417 6.39189 1.86715 6.35518 1.95857C6.31846 2.04999 6.29956 2.14804 6.29956 2.24708C6.29956 2.34612 6.31846 2.44417 6.35518 2.53559C6.39189 2.62701 6.4457 2.70999 6.51348 2.77973L8.89286 5.24793L1.66071 5.24793C1.46891 5.24793 1.28495 5.32697 1.14932 5.46766C1.0137 5.60835 0.9375 5.79917 0.9375 5.99814C0.9375 6.19711 1.0137 6.38793 1.14932 6.52862C1.28495 6.66931 1.46891 6.74835 1.66071 6.74835L8.89286 6.74835L6.51348 9.21654C6.4457 9.28629 6.39189 9.36926 6.35518 9.46068C6.31846 9.5521 6.29956 9.65016 6.29956 9.74919C6.29956 9.84823 6.31846 9.94629 6.35518 10.0377C6.39189 10.1291 6.4457 10.2121 6.51348 10.2818C6.64899 10.4216 6.83229 10.5 7.02335 10.5C7.21441 10.5 7.39771 10.4216 7.53322 10.2818L10.6358 7.05593C10.9074 6.77584 11.0609 6.39543 11.0625 5.99814C11.059 5.60345 10.9057 5.22609 10.6358 4.94784L7.53322 1.72193C7.39867 1.5812 7.21591 1.50142 7.02484 1.50002C6.83378 1.49861 6.64994 1.5757 6.51348 1.71443Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
                                        </div>
                                        @endif
                                    </div>
                                    <ul class="mb-14">
                                        @if ($elements['items_2'] && filled($data['items_2']))
                                        @foreach ($data['items_2'] as $item)
                                        <li class="flex items-center -m-2 mb-2">
                                            <div class="w-auto p-2">
                                                <div class="flex items-center justify-center w-7 h-7 bg-(--b-accent) rounded-full">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none">
                                                        <path d="M3.87459 10.3313C3.53396 10.3315 3.20728 10.1961 2.96662 9.95501L0.22153 7.21093C-0.0738435 6.91546 -0.0738435 6.43651 0.22153 6.14104C0.516999 5.84567 0.995953 5.84567 1.29142 6.14104L3.87459 8.72422L10.7086 1.89023C11.004 1.59486 11.483 1.59486 11.7785 1.89023C12.0738 2.1857 12.0738 2.66465 11.7785 2.96012L4.78256 9.95501C4.5419 10.1961 4.21523 10.3315 3.87459 10.3313Z" fill="white"></path>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="w-auto p-2">
                                                <span class="text-lg font-medium text-(--b-heading)">{{ $item['text'] }}</span>
                                            </div>
                                        </li>
                                        @endforeach
                                        @endif
                                        <li class="flex items-center -m-2 mb-2">
                                            <div class="w-auto p-2">
                                                <div class="flex items-center justify-center w-7 h-7 bg-(--b-accent) rounded-full">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none">
                                                        <path d="M3.87459 10.3313C3.53396 10.3315 3.20728 10.1961 2.96662 9.95501L0.22153 7.21093C-0.0738435 6.91546 -0.0738435 6.43651 0.22153 6.14104C0.516999 5.84567 0.995953 5.84567 1.29142 6.14104L3.87459 8.72422L10.7086 1.89023C11.004 1.59486 11.483 1.59486 11.7785 1.89023C12.0738 2.1857 12.0738 2.66465 11.7785 2.96012L4.78256 9.95501C4.5419 10.1961 4.21523 10.3315 3.87459 10.3313Z" fill="white"></path>
                                                    </svg>
                                                </div>
                                            </div>
                                            @if ($elements['extra_text_14'] && filled($data['extra_text_14']))
                                            <div class="w-auto p-2">
                                                <span class="text-lg font-medium text-(--b-heading)">{{ $data['extra_text_14'] }}</span>
                                            </div>
                                            @endif
                                        </li>
                                        </ul>
                                </div>
                                @if ($elements['link_4'])
                                <div class="w-full">
                                    @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-18 p-8 px-10 font-semibold border'])
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/3 p-5">
                <div class="p-px bg-gradient-white overflow-hidden rounded-3xl">
                    <div class="relative">
                        <div class="relative z-10 pt-14 px-10 pb-10 h-full">
                            <div class="flex flex-col justify-between h-full">
                                <div class="w-full">
                                    @if ($elements['extra_text_15'] && filled($data['extra_text_15']))
                                    <h3 class="mb-1 font-heading text-3xl font-bold text-(--b-heading)">{{ $data['extra_text_15'] }}</h3>
                                    @endif
                                    @if ($elements['extra_text_16'] && filled($data['extra_text_16']))
                                    <p class="mb-4 text-lg text-(--b-text) font-medium">{{ $data['extra_text_16'] }}</p>
                                    @endif
                                    <div class="mb-10 pb-10 border-b border-(--b-text)/20">
                                        @if ($elements['extra_text_17'] && filled($data['extra_text_17']))
                                        <span class="text-4xl font-medium text-(--b-heading)">{{ $data['extra_text_17'] }}</span>
                                        @endif
                                        @if ($elements['extra_text_18'] && filled($data['extra_text_18']))
                                        <span class="hidden text-4xl font-medium text-(--b-heading)">{{ $data['extra_text_18'] }}</span>
                                        @endif
                                        @if ($elements['extra_text_19'] && filled($data['extra_text_19']))
                                        <span class="text-(--b-text) font-medium">{{ $data['extra_text_19'] }}</span>
                                        @endif
                                        @if ($elements['extra_text_20'] && filled($data['extra_text_20']))
                                        <span class="hidden text-(--b-text) font-medium">{{ $data['extra_text_20'] }}</span>
                                        @endif
                                    </div>
                                    <div class="flex flex-wrap items-center justify-between -m-2 mb-6">
                                        @if ($elements['extra_text_21'] && filled($data['extra_text_21']))
                                        <div class="w-auto p-2">
                                            <h3 class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['extra_text_21'] }}</h3>
                                        </div>
                                        @endif
                                        @if ($elements['link_5'])
                                        <div class="w-auto p-2">
                                            <x-pb::button :pb="$pb" :button="$data['link_5']" class="flex items-center text-(--b-text) hover:text-(--b-text)"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none"><path d="M6.51348 1.71443C6.4457 1.78417 6.39189 1.86715 6.35518 1.95857C6.31846 2.04999 6.29956 2.14804 6.29956 2.24708C6.29956 2.34612 6.31846 2.44417 6.35518 2.53559C6.39189 2.62701 6.4457 2.70999 6.51348 2.77973L8.89286 5.24793L1.66071 5.24793C1.46891 5.24793 1.28495 5.32697 1.14932 5.46766C1.0137 5.60835 0.9375 5.79917 0.9375 5.99814C0.9375 6.19711 1.0137 6.38793 1.14932 6.52862C1.28495 6.66931 1.46891 6.74835 1.66071 6.74835L8.89286 6.74835L6.51348 9.21654C6.4457 9.28629 6.39189 9.36926 6.35518 9.46068C6.31846 9.5521 6.29956 9.65016 6.29956 9.74919C6.29956 9.84823 6.31846 9.94629 6.35518 10.0377C6.39189 10.1291 6.4457 10.2121 6.51348 10.2818C6.64899 10.4216 6.83229 10.5 7.02335 10.5C7.21441 10.5 7.39771 10.4216 7.53322 10.2818L10.6358 7.05593C10.9074 6.77584 11.0609 6.39543 11.0625 5.99814C11.059 5.60345 10.9057 5.22609 10.6358 4.94784L7.53322 1.72193C7.39867 1.5812 7.21591 1.50142 7.02484 1.50002C6.83378 1.49861 6.64994 1.5757 6.51348 1.71443Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
                                        </div>
                                        @endif
                                    </div>
                                    @if ($elements['items_3'] && filled($data['items_3']))
                                    <ul class="mb-14">
                                        @foreach ($data['items_3'] as $item)
                                        <li class="flex items-center -m-2 mb-2">
                                            <div class="w-auto p-2">
                                                <div class="flex items-center justify-center w-7 h-7 bg-(--b-accent) rounded-full">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewbox="0 0 12 12" fill="none">
                                                        <path d="M3.87459 10.3313C3.53396 10.3315 3.20728 10.1961 2.96662 9.95501L0.22153 7.21093C-0.0738435 6.91546 -0.0738435 6.43651 0.22153 6.14104C0.516999 5.84567 0.995953 5.84567 1.29142 6.14104L3.87459 8.72422L10.7086 1.89023C11.004 1.59486 11.483 1.59486 11.7785 1.89023C12.0738 2.1857 12.0738 2.66465 11.7785 2.96012L4.78256 9.95501C4.5419 10.1961 4.21523 10.3315 3.87459 10.3313Z" fill="white"></path>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="w-auto p-2">
                                                <span class="text-lg font-medium text-(--b-heading)">{{ $item['text'] }}</span>
                                            </div>
                                        </li>
                                        @endforeach
                                        </ul>
                                    @endif
                                </div>
                                @if ($elements['link_6'])
                                <div class="w-full">
                                    @include('page-builder.partials.button', ['button' => $data['link_6'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-18 p-8 px-10 font-semibold border'])
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
