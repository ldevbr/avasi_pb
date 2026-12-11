<div class="bg-no-repeat bg-cover overflow-x-clip relative">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
    @endif
    <div class="container mx-auto px-4 relative">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <div class="bg-(--b-background) p-12">
                    <span class="mb-6 block">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewbox="0 0 48 48" fill="none">
                            <path d="M14 40H40" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M8 40V34L34 8L40 14L14 40H8Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M34 20L28 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                    <h2 class="text-xl mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="text-(--b-text) max-w-md mb-4">{{ $data['subtitle'] }}</p>
                    @endif
                    <x-pb::button :pb="$pb" :button="$data['button']" class="inline-flex items-center text-(--b-accent) hover:text-(--b-accent) transition duration-200"><x-slot:after><span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none"><path d="M12.8415 12L10.1204 8.8254C9.94067 8.61574 9.96495 8.30009 10.1746 8.12038C10.3843 7.94067 10.6999 7.96495 10.8796 8.17461L13.8796 11.6746C14.0401 11.8619 14.0401 12.1382 13.8796 12.3254L10.8796 15.8254C10.6999 16.0351 10.3843 16.0593 10.1746 15.8796C9.96495 15.6999 9.94067 15.3843 10.1204 15.1746L12.8415 12Z" fill="currentColor"></path></svg></span></x-slot:after></x-pb::button>
                </div>
            </div>
            <div class="w-full lg:w-1/2 p-4">
                <div class="bg-(--b-background) p-12">
                    <span class="mb-6 block">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewbox="0 0 48 48" fill="none">
                            <path d="M24 44C24 44 40 36 40 24V10L24 4L8 10V24C8 36 24 44 24 44Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M15 24L21 30L33 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                    @if ($elements['note'] && filled($data['note']))
                    <h2 class="text-xl mb-4 text-(--b-heading)">{{ $data['note'] }}</h2>
                    @endif
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <p class="text-(--b-text) max-w-md mb-4">{{ $data['extra_text'] }}</p>
                    @endif
                    @if ($elements['secondary_button'])
                    <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="inline-flex items-center text-(--b-accent) hover:text-(--b-accent) transition duration-200"><x-slot:after><span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none"><path d="M12.8415 12L10.1204 8.8254C9.94067 8.61574 9.96495 8.30009 10.1746 8.12038C10.3843 7.94067 10.6999 7.96495 10.8796 8.17461L13.8796 11.6746C14.0401 11.8619 14.0401 12.1382 13.8796 12.3254L10.8796 15.8254C10.6999 16.0351 10.3843 16.0593 10.1746 15.8796C9.96495 15.6999 9.94067 15.3843 10.1204 15.1746L12.8415 12Z" fill="currentColor"></path></svg></span></x-slot:after></x-pb::button>
                    @endif
                </div>
            </div>
            <div class="w-full lg:w-1/2 p-4">
                <div class="bg-(--b-background) p-12">
                    <span class="mb-6 block">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewbox="0 0 48 48" fill="none">
                            <path d="M14 40H40" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M8 40V34L34 8L40 14L14 40H8Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M34 20L28 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <h2 class="text-xl mb-4 text-(--b-heading)">{{ $data['extra_text_2'] }}</h2>
                    @endif
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <p class="text-(--b-text) max-w-md mb-4">{{ $data['extra_text_3'] }}</p>
                    @endif
                    @if ($elements['link'])
                    <x-pb::button :pb="$pb" :button="$data['link']" class="inline-flex items-center text-(--b-accent) hover:text-(--b-accent) transition duration-200"><x-slot:after><span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none"><path d="M12.8415 12L10.1204 8.8254C9.94067 8.61574 9.96495 8.30009 10.1746 8.12038C10.3843 7.94067 10.6999 7.96495 10.8796 8.17461L13.8796 11.6746C14.0401 11.8619 14.0401 12.1382 13.8796 12.3254L10.8796 15.8254C10.6999 16.0351 10.3843 16.0593 10.1746 15.8796C9.96495 15.6999 9.94067 15.3843 10.1204 15.1746L12.8415 12Z" fill="currentColor"></path></svg></span></x-slot:after></x-pb::button>
                    @endif
                </div>
            </div>
            <div class="w-full lg:w-1/2 p-4">
                <div class="bg-(--b-background) p-12">
                    <span class="mb-6 block">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewbox="0 0 48 48" fill="none">
                            <path d="M24 44C24 44 40 36 40 24V10L24 4L8 10V24C8 36 24 44 24 44Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M15 24L21 30L33 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                    <h2 class="text-xl mb-4 text-(--b-heading)">{{ $data['extra_text_4'] }}</h2>
                    @endif
                    @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                    <p class="text-(--b-text) max-w-md mb-4">{{ $data['extra_text_5'] }}</p>
                    @endif
                    @if ($elements['link_2'])
                    <x-pb::button :pb="$pb" :button="$data['link_2']" class="inline-flex items-center text-(--b-accent) hover:text-(--b-accent) transition duration-200"><x-slot:after><span><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none"><path d="M12.8415 12L10.1204 8.8254C9.94067 8.61574 9.96495 8.30009 10.1746 8.12038C10.3843 7.94067 10.6999 7.96495 10.8796 8.17461L13.8796 11.6746C14.0401 11.8619 14.0401 12.1382 13.8796 12.3254L10.8796 15.8254C10.6999 16.0351 10.3843 16.0593 10.1746 15.8796C9.96495 15.6999 9.94067 15.3843 10.1204 15.1746L12.8415 12Z" fill="currentColor"></path></svg></span></x-slot:after></x-pb::button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
