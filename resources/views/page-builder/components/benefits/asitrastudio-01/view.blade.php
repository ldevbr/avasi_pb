<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <h1 class="font-heading text-6xl sm:text-8xl md:text-9xl tracking-tighter mb-20 text-(--b-heading)">{{ $data['title'] }}</h1>
    <div class="pb-10 pt-20 lg:pt-10 px-8 sm:px-12 xl:px-32 bg-(--b-heading) rounded-4xl text-(--b-background)">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
          <div class="max-w-lg mx-auto">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <h3 class="text-(--b-background) text-5xl lg:text-7xl tracking-tight mb-6">{{ $data['subtitle'] }}</h3>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="max-w-sm text-lg text-(--b-background) mb-10">{{ $data['extra_text'] }}</p>
            @endif
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group inline-flex py-5 px-8 items-center justify-center leading-none font-medium border"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-100"><svg width="10" height="10" viewbox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 1L1 9" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9 8.33571V1H1.66429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
          </div>
        </div>
        @if ($elements['image'])
        <div class="w-full lg:w-1/2 px-4">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full', 'placeholderClass' => 'block w-full aspect-[4/3]'])
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
