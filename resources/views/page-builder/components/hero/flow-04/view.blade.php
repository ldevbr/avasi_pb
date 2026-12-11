<div class="overflow-x-clip">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap -mx-4 items-center">
                <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
                    <div class="max-w-lg lg:max-w-none mx-auto">
                        <h1 class="font-heading text-5xl sm:text-6xl sm:text-7xl xl:text-8xl tracking-tight text-(--b-heading) mb-8">{{ $data['title'] }}</h1>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="text-lg text-(--b-heading) mb-10">{{ $data['subtitle'] }}</p>
                        @endif
                        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex py-4 px-6 items-center justify-center text-lg font-medium border'])
                    </div>
                </div>
                <div class="w-full lg:w-1/2 px-4">
                    <div class="relative max-w-lg mx-auto lg:mr-0">
                        @if ($elements['image'])
                        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full relative rounded-2xl', 'placeholderClass' => 'block w-full relative rounded-2xl aspect-[4/3]'])
                        @endif
                        @if ($elements['secondary_button'])
                        <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn-secondary absolute bottom-0 left-0 group inline-flex p-6 m-4 sm:m-6 items-center font-medium"><x-slot:before><svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.5 4C0.5 1.79086 2.29086 0 4.5 0H16.5C18.7091 0 20.5 1.79086 20.5 4V16C20.5 18.2091 18.7091 20 16.5 20H4.5C2.29086 20 0.5 18.2091 0.5 16V4Z" fill="currentColor"></path><circle cx="7.16667" cy="6.66667" r="1.66667" fill="currentColor"></circle><ellipse cx="10.5002" cy="13.3333" rx="1.66667" ry="1.66667" fill="currentColor"></ellipse><circle cx="13.8332" cy="6.66667" r="1.66667" fill="currentColor"></circle></svg></x-slot:before><x-slot:after><span class="transform group-hover:translate-x-1 transition duration-150"><svg width="21" height="20" viewbox="0 0 21 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.25 10H15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M10.5 4.75L15.75 10L10.5 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
