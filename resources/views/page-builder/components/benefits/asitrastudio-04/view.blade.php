<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <h1 class="font-heading text-6xl sm:text-8xl md:text-9xl tracking-tighter mb-20 text-(--b-heading)">{{ $data['title'] }}</h1>
    <div class="mb-6 pb-10 pt-20 lg:pt-10 px-10 max-w-xl lg:max-w-none mx-auto bg-(--b-background) rounded-4xl">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-7/12 px-4 mb-12 lg:mb-0">
          <div class="max-w-sm xl:max-w-lg mx-auto">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <h3 class="text-5xl xl:text-7xl tracking-tight mb-6 text-(--b-heading)">{{ $data['subtitle'] }}</h3>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="max-w-md text-lg text-(--b-text) mb-10">{{ $data['extra_text'] }}</p>
            @endif
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group inline-flex py-5 px-8 items-center justify-center leading-none font-medium border"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-100"><svg width="10" height="10" viewbox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 1L1 9" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9 8.33571V1H1.66429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
          </div>
        </div>
        @if ($elements['image'])
        <div class="w-full lg:w-5/12">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full rounded-4xl', 'placeholderClass' => 'block w-full rounded-4xl aspect-[4/3]'])
        </div>
        @endif
      </div>
    </div>
    <div class="pb-10 pt-20 lg:pt-10 px-10 max-w-xl lg:max-w-none mx-auto bg-(--b-background) rounded-4xl">
      <div class="flex flex-wrap -mx-4 items-center">
        @if ($elements['image_2'])
        <div class="w-full lg:w-5/12 order-last lg:order-first">
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'block w-full rounded-4xl', 'placeholderClass' => 'block w-full rounded-4xl aspect-[4/3]'])
        </div>
        @endif
        <div class="w-full lg:w-7/12 px-4 mb-12 lg:mb-0">
          <div class="max-w-sm xl:max-w-lg mx-auto">
            @if ($elements['note'] && filled($data['note']))
            <h3 class="text-5xl xl:text-7xl tracking-tight mb-6 text-(--b-heading)">{{ $data['note'] }}</h3>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p class="max-w-md text-lg text-(--b-text) mb-10">{{ $data['extra_text_2'] }}</p>
            @endif
            @if ($elements['secondary_button'])
            <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn-secondary group inline-flex py-5 px-8 items-center justify-center leading-none font-medium border"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-100"><svg width="10" height="10" viewbox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 1L1 9" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9 8.33571V1H1.66429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
