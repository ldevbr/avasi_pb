<div class="overflow-x-clip">
    <div class="py-1 text-center bg-(--b-accent)">
        <div class="text-sm font-light text-(--b-button-text)">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <span>{{ $data['subtitle'] }}</span>
            @endif
            <x-pb::button :pb="$pb" :button="$data['button']" class="inline-flex items-center"><x-slot:after><span><svg xmlns="http://www.w3.org/2000/svg" width="12" height="13" viewbox="0 0 12 13" fill="none"><path d="M6.51348 2.21443C6.4457 2.28417 6.39189 2.36715 6.35518 2.45857C6.31846 2.54999 6.29956 2.64804 6.29956 2.74708C6.29956 2.84612 6.31846 2.94418 6.35518 3.0356C6.39189 3.12702 6.4457 3.20999 6.51348 3.27973L8.89286 5.74793L1.66071 5.74793C1.46891 5.74793 1.28495 5.82697 1.14932 5.96766C1.0137 6.10835 0.9375 6.29917 0.9375 6.49814C0.9375 6.69711 1.0137 6.88793 1.14932 7.02862C1.28495 7.16931 1.46891 7.24835 1.66071 7.24835L8.89286 7.24835L6.51348 9.71654C6.4457 9.78629 6.39189 9.86926 6.35518 9.96068C6.31846 10.0521 6.29956 10.1502 6.29956 10.2492C6.29956 10.3482 6.31846 10.4463 6.35518 10.5377C6.39189 10.6291 6.4457 10.7121 6.51348 10.7818C6.64899 10.9216 6.83228 11 7.02335 11C7.21441 11 7.39771 10.9216 7.53321 10.7818L10.6358 7.55594C10.9074 7.27584 11.0609 6.89543 11.0625 6.49814C11.059 6.10345 10.9057 5.72609 10.6358 5.44784L7.53321 2.22193C7.39867 2.0812 7.2159 2.00142 7.02484 2.00002C6.83378 1.99861 6.64994 2.0757 6.51348 2.21443Z" fill="white"></path></svg></span></x-slot:after></x-pb::button>
        </div>
    </div>
    <nav class="relative px-12 py-5">
        <div class="flex items-center justify-between">
            @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
            <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-9">
            @else
            <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
            @endif
            <ul class="hidden xl:absolute xl:top-1/2 xl:left-1/2 xl:transform xl:-translate-y-1/2 xl:-translate-x-1/2 xl:flex lg:justify-center gap-14">
                @if ($elements['secondary_button'])
                <li>
                    @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'text-lg text-(--b-heading) hover:text-(--b-text) font-medium transition duration-200'])
                </li>
                @endif
                @if ($elements['link'])
                <li>
                    @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'text-lg text-(--b-heading) hover:text-(--b-text) font-medium transition duration-200'])
                </li>
                @endif
                @if ($elements['link_2'])
                <li>
                    <x-pb::button :pb="$pb" :button="$data['link_2']" class="flex items-center text-lg text-(--b-heading) hover:text-(--b-text) font-medium transition duration-200"><x-slot:after><div class="transform"><svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewbox="0 0 13 13" fill="none"><g><path d="M11.8098 3.51666C11.7362 3.43826 11.6487 3.37604 11.5523 3.33357C11.4559 3.2911 11.3525 3.26924 11.2481 3.26924C11.1436 3.26924 11.0402 3.2911 10.9438 3.33357C10.8474 3.37604 10.7599 3.43826 10.6864 3.51666L7.06305 7.34761C6.9895 7.42601 6.902 7.48824 6.8056 7.5307C6.70919 7.57317 6.60579 7.59503 6.50135 7.59503C6.39691 7.59503 6.29351 7.57317 6.19711 7.5307C6.1007 7.48824 6.0132 7.42601 5.93966 7.34761L2.31633 3.51666C2.24279 3.43826 2.15529 3.37604 2.05888 3.33357C1.96248 3.2911 1.85907 3.26924 1.75464 3.26924C1.6502 3.26924 1.5468 3.2911 1.45039 3.33357C1.35399 3.37604 1.26649 3.43826 1.19294 3.51666C1.0456 3.67338 0.962891 3.88538 0.962891 4.10636C0.962891 4.32734 1.0456 4.53934 1.19294 4.69606L4.82418 8.53537C5.26918 9.00529 5.87241 9.26924 6.50135 9.26924C7.13029 9.26924 7.73352 9.00529 8.17852 8.53537L11.8098 4.69606C11.9571 4.53934 12.0398 4.32734 12.0398 4.10636C12.0398 3.88538 11.9571 3.67338 11.8098 3.51666Z" fill="currentColor"></path></g><defs><clippath><rect width="12" height="12" fill="white" transform="translate(0.5 0.5)"></rect></clippath></defs></svg></div></x-slot:after></x-pb::button>
                </li>
                @endif
                @if ($elements['link_3'])
                <li>
                    @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'text-lg text-(--b-heading) hover:text-(--b-text) font-medium transition duration-200'])
                </li>
                @endif
            </ul>
            <div class="hidden xl:flex items-center gap-2">
                <span class="hidden 2xl:block mr-8">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none">
                        <g clip-path="url(#clip0_231_6677)">
                            <path d="M19.6343 17.871L15.7634 13.9984C18.6598 10.1278 17.87 4.64195 13.9994 1.74551C10.1288 -1.15092 4.64292 -0.361157 1.74649 3.50949C-1.14994 7.38013 -0.36018 12.866 3.51046 15.7624C6.61969 18.0891 10.8901 18.0891 13.9994 15.7624L17.872 19.635C18.3587 20.1216 19.1477 20.1216 19.6343 19.635C20.121 19.1483 20.121 18.3593 19.6343 17.8727L19.6343 17.871ZM8.7872 15.015C5.34716 15.015 2.55848 12.2263 2.55848 8.78623C2.55848 5.34618 5.34716 2.55751 8.7872 2.55751C12.2273 2.55751 15.0159 5.34618 15.0159 8.78623C15.0123 12.2247 12.2257 15.0113 8.7872 15.015Z" fill="currentColor"></path>
                        </g>
                        <defs>
                            <clippath>
                                <rect width="20" height="20" fill="white"></rect>
                            </clippath>
                        </defs>
                    </svg>
                </span>
                @if ($elements['link_4'])
                @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-12 p-5 px-6 font-semibold bg-transparent border'])
                @endif
                @if ($elements['link_5'])
                @include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'pb-btn inline-flex justify-center items-center text-center h-12 p-5 px-6 font-semibold'])
                @endif
            </div>
            <span class="flex items-center justify-center h-12 p-5 text-(--b-heading) border border-(--b-text)/20 xl:hidden rounded-full">
                <svg width="20" height="16" viewbox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M18.75 6.75003H1.25C0.559648 6.75003 0 7.30968 0 8.00003C0 8.69038 0.559648 9.25003 1.25 9.25003H18.75C19.4404 9.25003 20 8.69038 20 8.00003C20 7.30968 19.4404 6.75003 18.75 6.75003Z" fill="currentColor"></path>
                    <path d="M1.25 3.41669H18.75C19.4404 3.41669 20 2.85704 20 2.16669C20 1.47634 19.4404 0.916687 18.75 0.916687H1.25C0.559648 0.916687 0 1.47634 0 2.16669C0 2.85704 0.559648 3.41669 1.25 3.41669Z" fill="currentColor"></path>
                    <path d="M18.75 12.5834H1.25C0.559648 12.5834 0 13.143 0 13.8334C0 14.5237 0.559648 15.0834 1.25 15.0834H18.75C19.4404 15.0834 20 14.5237 20 13.8334C20 13.143 19.4404 12.5834 18.75 12.5834Z" fill="currentColor"></path>
                </svg>
            </span>
        </div>
    </nav>
    <div class="hidden absolute w-full z-40 px-8 lg:px-20 2xl:px-40">
        <div>
            <div class="bg-(--b-heading) rounded-3xl text-(--b-background)">
                <div class="flex flex-wrap divide-x divide-(--b-background)/20">
                    <div class="w-7/12 py-20">
                        <div class="flex px-16 -m-8">
                            <div class="w-1-2 p-8">
                                @if ($elements['note'] && filled($data['note']))
                                <h3 class="mb-10 font-heading text-2xl font-bold text-(--b-heading)">{{ $data['note'] }}</h3>
                                @endif
                                @if ($elements['link_6'])
                                @include('page-builder.partials.button', ['button' => $data['link_6'], 'class' => 'mb-6 block max-w-max text-lg hover:text-(--b-text) font-medium'])
                                @endif
                                @if ($elements['link_7'])
                                @include('page-builder.partials.button', ['button' => $data['link_7'], 'class' => 'mb-6 block max-w-max text-lg hover:text-(--b-text) font-medium'])
                                @endif
                                @if ($elements['link_8'])
                                @include('page-builder.partials.button', ['button' => $data['link_8'], 'class' => 'mb-6 block max- w-max text-lg hover:text-(--b-text) font-medium'])
                                @endif
                                @if ($elements['link_9'])
                                @include('page-builder.partials.button', ['button' => $data['link_9'], 'class' => 'mb-6 block max-w-max text-lg hover:text-(--b-text) font-medium'])
                                @endif
                                @if ($elements['link_10'])
                                @include('page-builder.partials.button', ['button' => $data['link_10'], 'class' => 'block max-w-max text-lg hover:text-(--b-text) font-medium'])
                                @endif
                            </div>
                            <div class="w-1/2 p-8">
                                @if ($elements['extra_text'] && filled($data['extra_text']))
                                <h3 class="mb-10 font-heading text-2xl font-bold text-(--b-heading)">{{ $data['extra_text'] }}</h3>
                                @endif
                                @if ($elements['link_11'])
                                @include('page-builder.partials.button', ['button' => $data['link_11'], 'class' => 'mb-2.5 block max-w-max text-lg hover:text-(--b-background) font-medium'])
                                @endif
                                @if ($elements['items'] && filled($data['items']))
                                @foreach ($data['items'] as $item)
                                <p class="text-sm mb-6 text-(--b-background) font-medium">{{ $item['text'] }}</p>
                                @endforeach
                                @endif
                                @if ($elements['link_12'])
                                @include('page-builder.partials.button', ['button' => $data['link_12'], 'class' => 'mb-2.5 block max-w-max text-lg hover:text-(--b-background) font-medium'])
                                @endif
                                @if ($elements['link_13'])
                                @include('page-builder.partials.button', ['button' => $data['link_13'], 'class' => 'mb-2.5 block max-w-max text-lg hover:text-(--b-background) font-medium'])
                                @endif
                                </div>
                        </div>
                    </div>
                    <div class="flex-1 py-20">
                        <div class="px-16">
                            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                            <h3 class="mb-10 font-heading text-2xl font-bold text-(--b-heading)">{{ $data['extra_text_2'] }}</h3>
                            @endif
                            @if ($elements['items_2'] && filled($data['items_2']))
                            @foreach ($data['items_2'] as $item)
                            <div class="mb-6">
                                <div class="flex flex-wrap items-center -m-4">
                                    <div class="w-auto p-4">
                                        <div class="overflow-hidden rounded-3xl">
                                            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full h-full object-cover', 'placeholderClass' => 'w-full h-full object-cover'])
                                        </div>
                                    </div>
                                    <div class="flex-1 p-4">
                                        <h3 class="mb-6 text-xl font-medium leading-snug text-(--b-heading)">{{ $item['text'] }}</h3>
                                        <x-pb::button :pb="$pb" :button="$item['button']" class="flex flex-wrap items-center text-(--b-accent) hover:text-(--b-accent)"><x-slot:after><svg width="12" height="12" viewbox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6.51348 1.71443C6.4457 1.78417 6.39189 1.86715 6.35518 1.95857C6.31846 2.04999 6.29956 2.14804 6.29956 2.24708C6.29956 2.34612 6.31846 2.44417 6.35518 2.53559C6.39189 2.62701 6.4457 2.70999 6.51348 2.77973L8.89286 5.24793L1.66071 5.24793C1.46891 5.24793 1.28495 5.32697 1.14932 5.46766C1.0137 5.60835 0.9375 5.79917 0.9375 5.99814C0.9375 6.19711 1.0137 6.38793 1.14932 6.52862C1.28495 6.66931 1.46891 6.74835 1.66071 6.74835L8.89286 6.74835L6.51348 9.21654C6.4457 9.28629 6.39189 9.36926 6.35518 9.46068C6.31846 9.5521 6.29956 9.65016 6.29956 9.74919C6.29956 9.84823 6.31846 9.94629 6.35518 10.0377C6.39189 10.1291 6.4457 10.2121 6.51348 10.2818C6.64899 10.4216 6.83229 10.5 7.02335 10.5C7.21441 10.5 7.39771 10.4216 7.53322 10.2818L10.6358 7.05593C10.9074 6.77584 11.0609 6.39543 11.0625 5.99814C11.059 5.60345 10.9057 5.22609 10.6358 4.94784L7.53322 1.72193C7.39867 1.5812 7.21591 1.50142 7.02484 1.50002C6.83378 1.49861 6.64994 1.5757 6.51348 1.71443Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            @endif
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
