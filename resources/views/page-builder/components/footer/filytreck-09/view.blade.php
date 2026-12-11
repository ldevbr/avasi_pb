<div class="overflow-x-clip">
    @if ($elements['items'] && filled($data['items']))
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-10 pb-16">
            @foreach ($data['items'] as $item)
            <div class="w-full sm:w-1/2 lg:w-1/4 p-10">
                <h3 class="mb-8 font-heading text-2xl text-(--b-background) font-bold text-center">{{ $item['text'] }}</h3>
                @if ($elements['menu'])
                <ul class="text-center">
                    @foreach ($pb->menu($data['menu']) as $link)
                    <li class="mb-6"><a href="{{ $link['href'] ?? '#' }}" class="text-lg text-(--b-background) hover:text-(--b-background) font-medium transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
                    @endforeach
                    </ul>
                @endif
            </div>
            @endforeach
            </div>
    </div>
    @endif
    <div class="bg-(--b-accent)">
        <div class="container mx-auto px-4">
            <div class="py-6">
                <div class="flex flex-wrap items-center justify-between -m-2">
                    @if ($elements['copyright'] && filled($data['copyright']))
                    <div class="w-auto p-2">
                        <p class="text-(--b-background) font-medium">{{ $data['copyright'] }}</p>
                    </div>
                    @endif
                    <div class="w-auto p-2">
                        <div class="flex flex-wrap items-center -m-2">
                            @if ($elements['menu_5'])
                            <div class="w-auto p-2">
                                <ul class="flex flex-wrap gap-4">
                                    @foreach ($pb->menu($data['menu_5']) as $link)
                                    <li><a href="{{ $link['href'] ?? '#' }}" class="text-(--b-background) hover:text-(--b-background) font-medium transition duration-200" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
                                    @endforeach
                                    </ul>
                            </div>
                            @endif
                            <div class="w-auto p-2">
                                <ul class="flex flex-wrap gap-2">
                                    <li>
                                        <span class="flex items-center justify-center w-10 h-10 bg-(--b-surface) hover:bg-(--b-surface) rounded-full transition duration-200">
                                            <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M12.3731 1.20056H14.7039L9.61187 7.02038L15.6022 14.9398H10.9118L7.23814 10.1367L3.03463 14.9398H0.702494L6.14886 8.71489L0.402344 1.20056H5.21177L8.53245 5.59079L12.3731 1.20056ZM11.5551 13.5448H12.8466L4.51001 2.52235H3.12411L11.5551 13.5448Z" fill="currentColor"></path>
                                            </svg>
                                        </span>
                                    </li>
                                    <li>
                                        <span class="flex items-center justify-center w-10 h-10 bg-(--b-surface) hover:bg-(--b-surface) rounded-full transition duration-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewbox="0 0 17 17" fill="none">
                                                <g clip-path="url(#clip0_323_395)">
                                                    <path d="M0.25 1.89813C0.25 1.35919 0.438632 0.914572 0.815878 0.564277C1.19313 0.213966 1.68356 0.0388184 2.28716 0.0388184C2.87999 0.0388184 3.35963 0.211266 3.72611 0.556193C4.10336 0.911888 4.29199 1.37536 4.29199 1.94664C4.29199 2.46401 4.10876 2.89515 3.74228 3.24007C3.36503 3.59577 2.86921 3.77362 2.25483 3.77362H2.23866C1.64583 3.77362 1.16619 3.59577 0.79971 3.24007C0.433231 2.88438 0.25 2.43706 0.25 1.89813ZM0.460183 16.0451V5.2449H4.04947V16.0451H0.460183ZM6.03813 16.0451H9.62741V10.0144C9.62741 9.63718 9.67053 9.34616 9.75676 9.14138C9.90765 8.7749 10.1367 8.46501 10.4439 8.21172C10.7511 7.95842 11.1364 7.83177 11.5999 7.83177C12.8071 7.83177 13.4107 8.64555 13.4107 10.2731V16.0451H17V9.85277C17 8.25752 16.6228 7.04763 15.8682 6.22306C15.1137 5.3985 14.1167 4.98621 12.8772 4.98621C11.4867 4.98621 10.4035 5.58443 9.62741 6.78086V6.81319H9.61125L9.62741 6.78086V5.2449H6.03813C6.05968 5.58981 6.07046 6.66228 6.07046 8.46232C6.07046 10.2623 6.05968 12.7899 6.03813 16.0451Z" fill="currentColor"></path>
                                                </g>
                                                <defs>
                                                    <clippath>
                                                        <rect width="16.75" height="16.0063" fill="white" transform="translate(0.25 0.0388184)"></rect>
                                                    </clippath>
                                                </defs>
                                            </svg>
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
