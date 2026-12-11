<div class="p-4 overflow-x-clip">
        <div class="relative px-4 sm:px-8 rounded-3xl overflow-hidden">
            <div class="container px-4 mx-auto relative">
                <div class="flex flex-wrap mb-12 md:mb-24 xl:mb-40 -mx-4">
                    <div class="w-full lg:w-2/12 xl:w-3/12 px-4 mb-16 lg:mb-0">
                        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
                        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-8 w-auto">
                        @else
                        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
                        @endif
                    </div>
                    @if ($elements['items'] && filled($data['items']))
                    <div class="w-full md:w-7/12 lg:w-7/12 xl:w-6/12 px-4 mb-16 lg:mb-0">
                        <div class="flex flex-wrap -mx-4">
                            @foreach ($data['items'] as $item)
                            <div class="w-1/2 sm:w-1/3 px-4 mb-8 sm:mb-0">
                                <h3 class="mb-6 font-bold text-(--b-heading)">{{ $item['text'] }}</h3>
                                @if ($elements['menu'])
                                <ul>
                                    @foreach ($pb->menu($data['menu']) as $link)
                                    <li class="mb-4"><a href="{{ $link['href'] ?? '#' }}" class="inline-block text-(--b-background) hover:text-(--b-accent) font-medium" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
                                    @endforeach
                                    </ul>
                                @endif
                            </div>
                            @endforeach
                            </div>
                    </div>
                    @endif
                    <div class="w-full md:w-5/12 lg:w-3/12 xl:w-3/12 px-4">
                        <div class="flex flex-col w-full">
                            <div>
                                <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group flex p-1 max-w-xs mb-4 items-center"><x-slot:before><div class="shrink-0 flex items-center justify-center w-12 h-12 text-(--b-button-text) group-hover:text-(--b-accent) bg-(--b-heading)/10 group-hover:bg-(--b-surface) rounded-full transition duration-200"><svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g clip-path="url(#clip0_229_2133)"><path d="M13.8577 23.9999V13.0532H17.5306L18.0816 8.78575H13.8577V6.06164C13.8577 4.82652 14.1993 3.98479 15.9725 3.98479L18.2303 3.98387V0.166954C17.8398 0.116212 16.4995 -0.00012207 14.9395 -0.00012207C11.682 -0.00012207 9.45185 1.98824 9.45185 5.639V8.78575H5.76782V13.0532H9.45185V23.9999H13.8577Z" fill="currentColor"></path></g></svg></div></x-slot:before></x-pb::button>
                                @if ($elements['secondary_button'])
                                <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn-secondary group flex p-1 max-w-xs mb-4 items-center"><x-slot:before><div class="shrink-0 flex items-center justify-center w-12 h-12 text-(--b-button-text) group-hover:text-(--b-accent) bg-(--b-heading)/10 group-hover:bg-(--b-surface) rounded-full transition duration-200"><svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.8 2H16.2C19.4 2 22 4.6 22 7.8V16.2C22 17.7383 21.3889 19.2135 20.3012 20.3012C19.2135 21.3889 17.7383 22 16.2 22H7.8C4.6 22 2 19.4 2 16.2V7.8C2 6.26174 2.61107 4.78649 3.69878 3.69878C4.78649 2.61107 6.26174 2 7.8 2ZM7.6 4C6.64522 4 5.72955 4.37928 5.05442 5.05442C4.37928 5.72955 4 6.64522 4 7.6V16.4C4 18.39 5.61 20 7.6 20H16.4C17.3548 20 18.2705 19.6207 18.9456 18.9456C19.6207 18.2705 20 17.3548 20 16.4V7.6C20 5.61 18.39 4 16.4 4H7.6ZM17.25 5.5C17.5815 5.5 17.8995 5.6317 18.1339 5.86612C18.3683 6.10054 18.5 6.41848 18.5 6.75C18.5 7.08152 18.3683 7.39946 18.1339 7.63388C17.8995 7.8683 17.5815 8 17.25 8C16.9185 8 16.6005 7.8683 16.3661 7.63388C16.1317 7.39946 16 7.08152 16 6.75C16 6.41848 16.1317 6.10054 16.3661 5.86612C16.6005 5.6317 16.9185 5.5 17.25 5.5ZM12 7C13.3261 7 14.5979 7.52678 15.5355 8.46447C16.4732 9.40215 17 10.6739 17 12C17 13.3261 16.4732 14.5979 15.5355 15.5355C14.5979 16.4732 13.3261 17 12 17C10.6739 17 9.40215 16.4732 8.46447 15.5355C7.52678 14.5979 7 13.3261 7 12C7 10.6739 7.52678 9.40215 8.46447 8.46447C9.40215 7.52678 10.6739 7 12 7ZM12 9C11.2044 9 10.4413 9.31607 9.87868 9.87868C9.31607 10.4413 9 11.2044 9 12C9 12.7956 9.31607 13.5587 9.87868 14.1213C10.4413 14.6839 11.2044 15 12 15C12.7956 15 13.5587 14.6839 14.1213 14.1213C14.6839 13.5587 15 12.7956 15 12C15 11.2044 14.6839 10.4413 14.1213 9.87868C13.5587 9.31607 12.7956 9 12 9Z" fill="currentColor"></path></svg></div></x-slot:before></x-pb::button>
                                @endif
                                @if ($elements['link'])
                                <x-pb::button :pb="$pb" :button="$data['link']" class="pb-btn-secondary group flex p-1 max-w-xs mb-4 items-center"><x-slot:before><div class="shrink-0 flex items-center justify-center w-12 h-12 text-(--b-button-text) group-hover:text-(--b-accent) bg-(--b-heading)/10 group-hover:bg-(--b-surface) rounded-full transition duration-200"><svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19 3C19.5304 3 20.0391 3.21071 20.4142 3.58579C20.7893 3.96086 21 4.46957 21 5V19C21 19.5304 20.7893 20.0391 20.4142 20.4142C20.0391 20.7893 19.5304 21 19 21H5C4.46957 21 3.96086 20.7893 3.58579 20.4142C3.21071 20.0391 3 19.5304 3 19V5C3 4.46957 3.21071 3.96086 3.58579 3.58579C3.96086 3.21071 4.46957 3 5 3H19ZM18.5 18.5V13.2C18.5 12.3354 18.1565 11.5062 17.5452 10.8948C16.9338 10.2835 16.1046 9.94 15.24 9.94C14.39 9.94 13.4 10.46 12.92 11.24V10.13H10.13V18.5H12.92V13.57C12.92 12.8 13.54 12.17 14.31 12.17C14.6813 12.17 15.0374 12.3175 15.2999 12.5801C15.5625 12.8426 15.71 13.1987 15.71 13.57V18.5H18.5ZM6.88 8.56C7.32556 8.56 7.75288 8.383 8.06794 8.06794C8.383 7.75288 8.56 7.32556 8.56 6.88C8.56 5.95 7.81 5.19 6.88 5.19C6.43178 5.19 6.00193 5.36805 5.68499 5.68499C5.36805 6.00193 5.19 6.43178 5.19 6.88C5.19 7.81 5.95 8.56 6.88 8.56ZM8.27 18.5V10.13H5.5V18.5H8.27Z" fill="currentColor"></path></svg></div></x-slot:before></x-pb::button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @if ($elements['copyright'] && filled($data['copyright']))
                <div class="md:text-right">
                    <p class="text-sm text-(--b-background)">{{ $data['copyright'] }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
