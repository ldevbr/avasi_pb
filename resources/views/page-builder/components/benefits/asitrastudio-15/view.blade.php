<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-lg lg:max-w-6xl mx-auto">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
          <div class="max-w-md">
            <h2 class="lg:max-w-md text-6xl sm:text-7xl mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-xl mb-10">{{ $data['subtitle'] }}</p>
            @endif
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group inline-flex items-center leading-none font-medium pb-2 border-b-2"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-100"><svg width="11" height="11" viewbox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.5 1.5L1.5 9.5" stroke="black" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9.5 8.83571V1.5H2.16429" stroke="black" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
          </div>
        </div>
        @if ($elements['image'])
        <div class="w-full lg:w-1/2 px-4">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block lg:ml-auto w-full', 'placeholderClass' => 'block lg:ml-auto w-full aspect-[4/3]'])
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
