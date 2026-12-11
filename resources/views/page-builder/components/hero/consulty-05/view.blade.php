<div class="px-8 md:px-24 overflow-x-clip">
    <div class="relative">
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-full w-full object-cover rounded-2xl', 'placeholderClass' => 'h-full w-full object-cover rounded-2xl'])
        @endif
        <div class="absolute bottom-0 left-0 w-3/4 lg:w-5/12">
            <div class="bg-(--b-background) p-6 h-full rounded-tr-2xl">
                <div class="flex flex-col items-start justify-end h-full">
                    <h1 class="font-heading tracking-tight text-xl sm:text-3xl md:text-4xl font-semibold mb-6 max-w-xs sm:max-w-sm md:max-w-md text-(--b-heading)">{{ $data['title'] }}</h1>
                    <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary px-5 py-3 h-14 inline-flex items-center justify-center gap-2"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16" fill="none"><path d="M14 6.66675H7.33333C4.38781 6.66675 2 9.05456 2 12.0001V13.3334M14 6.66675L10 10.6667M14 6.66675L10 2.66675" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
                </div>
            </div>
        </div>
        <div class="absolute sm:bottom-6 bottom-3 sm:right-6 right-3">
            <span class="rounded-full bg-(--b-surface) h-16 w-16 flex items-center justify-center hover:bg-(--b-surface) focus:bg-(--b-surface) focus:ring-4 focus:ring-(--b-text)/20 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewbox="0 0 35 35" fill="none">
                    <path d="M27.7082 20.4167L17.4998 30.625M17.4998 30.625L7.2915 20.4167M17.4998 30.625L17.4998 4.375" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </span>
        </div>
    </div>
</div>
