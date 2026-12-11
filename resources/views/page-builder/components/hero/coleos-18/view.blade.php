<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    <div class="relative">
      <div class="container px-4 mx-auto pt-24 pb-20">
        <div class="max-w-sm sm:max-w-md lg:max-w-xl">
            <div class="overflow-hidden">
                <div class="mb-8 flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    <div class="shrink-0 w-full p-5 snap-start">
                        <h1 class="text-3xl sm:text-4xl sm:text-5xl md:text-6xl font-heading text-(--b-heading) font-semibold mb-8">{{ $data['title'] }}</h1>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <p class="max-w-sm lg:max-w-md mb-8 text-(--b-text) text-sm lg:text-base">{{ $data['subtitle'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-5 snap-start">
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <h1 class="text-3xl sm:text-4xl sm:text-5xl md:text-6xl font-heading text-(--b-heading) font-semibold mb-8">{{ $data['extra_text'] }}</h1>
                        @endif
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <p class="max-w-sm lg:max-w-md mb-8 text-(--b-text) text-sm lg:text-base">{{ $data['extra_text_2'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-5 snap-start">
                        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                        <h1 class="text-3xl sm:text-4xl sm:text-5xl md:text-6xl font-heading text-(--b-heading) font-semibold mb-8">{{ $data['extra_text_3'] }}</h1>
                        @endif
                        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                        <p class="max-w-sm lg:max-w-md mb-8 text-(--b-text) text-sm lg:text-base">{{ $data['extra_text_4'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-5 snap-start">
                        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                        <h1 class="text-3xl sm:text-4xl sm:text-5xl md:text-6xl font-heading text-(--b-heading) font-semibold mb-8">{{ $data['extra_text_5'] }}</h1>
                        @endif
                        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                        <p class="max-w-sm lg:max-w-md mb-8 text-(--b-text) text-sm lg:text-base">{{ $data['extra_text_6'] }}</p>
                        @endif
                    </div>
                    <div class="shrink-0 w-full p-5 snap-start">
                        @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                        <h1 class="text-3xl sm:text-4xl sm:text-5xl md:text-6xl font-heading text-(--b-heading) font-semibold mb-8">{{ $data['extra_text_7'] }}</h1>
                        @endif
                        @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                        <p class="max-w-sm lg:max-w-md mb-8 text-(--b-text) text-sm lg:text-base">{{ $data['extra_text_8'] }}</p>
                        @endif
                    </div>
                </div>
            </div>
          <div class="flex items-center flex-wrap gap-6 mb-24">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex h-12 py-1 px-6 items-center text-center text-sm font-medium'])
            @if ($elements['secondary_button'])
            <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="flex items-center gap-2 group"><x-slot:before><div class="text-(--b-heading) transition duration-200"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none"><path d="M4.16699 10H15.8337" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M16.6663 10C16.6664 10.0826 16.6508 10.1643 16.6203 10.2406C16.5898 10.3169 16.545 10.3862 16.4886 10.4445L11.8685 15.2326C11.7548 15.3504 11.6005 15.4167 11.4396 15.4167C11.2787 15.4167 11.1244 15.3504 11.0107 15.2326C10.8969 15.1147 10.833 14.9548 10.833 14.7881C10.833 14.6214 10.8969 14.4615 11.0107 14.3436L15.2019 10L11.0107 5.65641C10.8969 5.53853 10.833 5.37864 10.833 5.21193C10.833 5.04522 10.8969 4.88533 11.0107 4.76745C11.1244 4.64957 11.2787 4.58334 11.4396 4.58334C11.6005 4.58334 11.7547 4.64956 11.8685 4.76745L16.4886 9.55554C16.545 9.61384 16.5898 9.68312 16.6203 9.75939C16.6508 9.83567 16.6664 9.91744 16.6663 10Z" fill="currentColor"></path></svg></div></x-slot:before></x-pb::button>
            @endif
          </div>
          <div class="flex gap-3">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
