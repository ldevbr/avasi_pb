<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative max-w-xs sm:max-w-md sm:max-w-lg lg:max-w-2xl xl:max-w-3xl px-4 mx-auto">
    <div class="relative max-w-md mx-auto px-4 sm:px-0 text-center">
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block mx-auto mb-10 w-full aspect-[4/3] max-h-[40rem]'])
      @endif
      <h1 class="pb-title text-(--b-heading) mb-4">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text) mb-10">{{ $data['subtitle'] }}</p>
      @endif
      <div class="sm:flex items-center justify-center">
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group relative sm:inline-flex mb-3 sm:mb-0 sm:mr-8 w-full sm:w-auto"><x-slot:after><span class="transform group-hover:translate-x-1 transition duration-200"><svg width="17" height="16" viewbox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.5 8H12.8333M12.8333 8L8.83334 4M12.8333 8L8.83334 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link flex sm:inline-flex items-center justify-center h-11 text-center rounded-lg transition duration-200'])
        @endif
      </div>
    </div>
  </div>
</div>
