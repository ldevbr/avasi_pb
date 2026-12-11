<div class="relative overflow-x-clip">
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full object-cover', 'placeholderClass' => 'w-full object-cover aspect-[4/3]'])
    @endif
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -mx-4">
            @if ($elements['items_2'] && filled($data['items_2']))
            <div class="w-full sm:w-1/2 lg:w-2/6 px-4">
                <div class="pt-32 pb-8 lg:pb-32 sm:border-r border-(--b-text)/20 h-full">
                    @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                    <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-11 mb-32">
                    @else
                    <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                    @endif
                    @foreach ($data['items_2'] as $item)
                    <p class="text-(--b-heading) tracking-tight max-w-xs mb-8">{{ $item['text'] }}</p>
                    @endforeach
                    </div>
            </div>
            @endif
            @if ($elements['items'] && filled($data['items']))
            @foreach ($data['items'] as $item)
            <div class="w-full sm:w-1/2 lg:w-1/6 px-4">
                <div class="pb-8 sm:py-32 lg:border-r border-(--b-text)/20 h-full">
                    <p class="tracking-tight text-(--b-heading) text-sm font-semibold mb-12 lg:mb-40">{{ $item['text'] }}</p>
                    @if ($elements['menu'])
                    <ul class="flex flex-col gap-4">
                        @foreach ($pb->menu($data['menu']) as $link)
                        <li>
                            <a href="{{ $link['href'] ?? '#' }}" class="tracking-tight text-sm text-(--b-heading) hover:text-(--b-accent) transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
                        </li>
                        @endforeach
                        </ul>
                    @endif
                </div>
            </div>
            @endforeach
            @endif
            <div class="w-full sm:w-1/2 lg:w-1/6 px-4">
                <div class="pb-32 pt-8 sm:pt-32 sm:border-r border-(--b-text)/20 h-full">
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="tracking-tight text-(--b-heading) text-sm font-semibold mb-12 lg:mb-56">{{ $data['subtitle'] }}</p>
                    @endif
                    <div class="flex rounded-md border border-(--b-text)/20 w-28">
                        <span class="flex items-center justify-center h-8 flex-1 bg-(--b-background) hover:bg-(--b-accent) transition duration-200 rounded-tl-md rounded-bl-md">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewbox="0 0 13 13" fill="none">
                                <g clip-path="url(#clip0_813_25332)">
                                  <path d="M3.18607 11.375H0.698214V3.78065H3.18607V11.375ZM1.9408 2.74472C1.14527 2.74472 0.5 2.12011 0.5 1.36601C0.5 1.00378 0.651799 0.656397 0.922002 0.400266C1.1922 0.144136 1.55868 0.000244141 1.9408 0.000244141C2.32293 0.000244141 2.6894 0.144136 2.95961 0.400266C3.22981 0.656397 3.38161 1.00378 3.38161 1.36601C3.38161 2.12011 2.73607 2.74472 1.9408 2.74472ZM12.4973 11.375H10.0148V7.67812C10.0148 6.79706 9.99607 5.66718 8.72134 5.66718C7.42786 5.66718 7.22964 6.6244 7.22964 7.61464V11.375H4.74446V3.78065H7.13054V4.81659H7.16536C7.4975 4.21991 8.30884 3.59022 9.51929 3.59022C12.0371 3.59022 12.5 5.1619 12.5 7.20331V11.375H12.4973Z" fill="white"></path>
                                </g>
                                <defs>
                                  <clippath>
                                    <rect width="12" height="13" fill="white" transform="translate(0.5)"></rect>
                                  </clippath>
                                </defs>
                            </svg>
                        </span>
                        <span class="flex items-center justify-center h-8 flex-1 bg-(--b-background) hover:bg-(--b-accent) transition duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="13" viewbox="0 0 8 13" fill="none">
                                <path d="M5.40123 4.53204L5.40123 3.35121C5.40123 2.83952 5.53738 2.564 6.49043 2.564H7.67039V0.595947L5.85507 0.595947C3.58591 0.595947 2.67824 1.89486 2.67824 3.35121V4.53204H0.862915L0.862915 6.50009H2.67824L2.67824 12.4042H5.40123L5.40123 6.50009H7.39809L7.67039 4.53204L5.40123 4.53204Z" fill="currentColor"></path>
                            </svg>
                        </span>
                        <span class="flex items-center justify-center h-8 flex-1 bg-(--b-background) hover:bg-(--b-accent) transition duration-200 rounded-tr-md rounded-br-md">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="13" viewbox="0 0 14 13" fill="none">
                                <path d="M13.8466 2.27985C13.3455 2.49602 12.8002 2.65159 12.2385 2.71218C12.8216 2.36572 13.2583 1.81837 13.4667 1.17283C12.9194 1.49837 12.3199 1.72664 11.6948 1.84752C11.4335 1.56819 11.1175 1.34566 10.7664 1.1938C10.4154 1.04194 10.0368 0.964006 9.6543 0.964851C8.10676 0.964851 6.86218 2.21926 6.86218 3.75862C6.86218 3.97478 6.88838 4.19095 6.93096 4.39893C4.61374 4.27774 2.54708 3.17072 1.17312 1.47579C0.922772 1.90339 0.79158 2.39027 0.793195 2.88577C0.793195 3.85524 1.28612 4.71007 2.03778 5.21282C1.59481 5.19537 1.16222 5.07362 0.775182 4.85746V4.89185C0.775182 6.24943 1.73482 7.37447 3.0138 7.63321C2.77365 7.69559 2.52662 7.7275 2.27851 7.72819C2.09673 7.72819 1.92478 7.71018 1.7512 7.68562C2.10492 8.79264 3.13498 9.59671 4.36155 9.62291C3.40191 10.3746 2.1999 10.8167 0.894727 10.8167C0.660549 10.8167 0.444384 10.8085 0.220032 10.7823C1.45807 11.5766 2.927 12.0351 4.50893 12.0351C9.64448 12.0351 12.4546 7.7806 12.4546 4.08778C12.4546 3.9666 12.4546 3.84541 12.4464 3.72423C12.9901 3.32629 13.4667 2.83337 13.8466 2.27985Z" fill="currentColor"></path>
                            </svg>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="absolute right-8 bottom-16">
        <span class="bg-(--b-accent) rounded-lg w-12 h-12 flex items-center justify-center hover:bg-(--b-accent) focus:bg-(--b-accent) transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none">
                <path d="M3.33331 6.66667L7.99998 2M7.99998 2L12.6666 6.66667M7.99998 2L7.99998 14" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </span>
    </div>
</div>
