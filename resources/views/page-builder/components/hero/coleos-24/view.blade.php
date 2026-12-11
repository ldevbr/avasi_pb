<div class="overflow-hidden overflow-x-clip">
  <div class="relative overflow-hidden">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 right-0 w-full h-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="container mx-auto px-4 relative">
      <div class="relative">
        <div class="pt-20 pb-48 relative z-20">
          <div class="max-w-xs sm:max-w-sm md:max-w-lg">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-heading text-(--b-heading) font-semibold mb-8">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
            <div class="flex items-center flex-wrap gap-6">
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex h-12 py-1 px-6 items-center text-center text-sm font-medium'])
              @if ($elements['secondary_button'])
              <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="flex items-center gap-2 group"><x-slot:before><div class="text-(--b-heading) transition duration-200"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20" fill="none"><path d="M4.16699 10H15.8337" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path><path d="M16.6663 10C16.6664 10.0826 16.6508 10.1643 16.6203 10.2406C16.5898 10.3169 16.545 10.3862 16.4886 10.4445L11.8685 15.2326C11.7548 15.3504 11.6005 15.4167 11.4396 15.4167C11.2787 15.4167 11.1244 15.3504 11.0107 15.2326C10.8969 15.1147 10.833 14.9548 10.833 14.7881C10.833 14.6214 10.8969 14.4615 11.0107 14.3436L15.2019 10L11.0107 5.65641C10.8969 5.53853 10.833 5.37864 10.833 5.21193C10.833 5.04522 10.8969 4.88533 11.0107 4.76745C11.1244 4.64957 11.2787 4.58334 11.4396 4.58334C11.6005 4.58334 11.7547 4.64956 11.8685 4.76745L16.4886 9.55554C16.545 9.61384 16.5898 9.68312 16.6203 9.75939C16.6508 9.83567 16.6664 9.91744 16.6663 10Z" fill="currentColor"></path></svg></div></x-slot:before></x-pb::button>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="transform -translate-y-24">
    <div class="container mx-auto px-4">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full sm:w-1/2 p-4">
          <div class="relative bg-(--b-heading) rounded-xl text-(--b-background)">
          </div>
        </div>
        <div class="w-full sm:w-1/2 p-4">
          <div class="relative">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
