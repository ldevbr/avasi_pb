<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4 mb-20 lg:mb-32 items-center">
      <div class="w-full sm:w-1/2 px-4 mb-8 sm:mb-0">
        <h1 class="font-heading text-6xl sm:text-8xl md:text-9xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h1>
      </div>
      <div class="w-full sm:w-1/2 px-4 text-right">
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group inline-flex items-center justify-center py-5 px-8 text-base leading-none border-1.5 font-medium"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-100"><svg width="11" height="11" viewbox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.5 1.5L1.5 9.5" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9.5 8.83571V1.5H2.16429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
      </div>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['items'] as $item)
      <div class="w-full lg:w-1/3 px-4 mb-6 lg:mb-0">
        <div class="h-full py-12 px-6 lg:px-8 xl:px-12 border rounded-4xl max-w-md mx-auto">
          <h4 class="text-2xl xl:text-3xl mb-8 text-(--b-heading)">{{ $item['text'] }}</h4>
          <x-pb::button :pb="$pb" :button="$item['button']" class="pb-btn-secondary group inline-flex items-center leading-none font-medium pb-2 border-b-2"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-100"><svg width="11" height="11" viewbox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.5 1.5L1.5 9.5" stroke="black" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9.5 8.83571V1.5H2.16429" stroke="black" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
