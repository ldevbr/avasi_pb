<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-lg mx-auto lg:max-w-none">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
          <div class="max-w-lg xl:max-w-none">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="block mb-4 text-sm text-(--b-heading)">{{ $data['badge'] }}</span>
            @endif
            <h1 class="font-heading text-5xl md:text-6xl 2xl:text-8xl text-(--b-heading) tracking-tighter mb-8">{{ $data['title'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="xl:text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4">
          <div class="flex flex-col sm:flex-row flex-wrap lg:justify-end">
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group inline-flex mb-3 sm:mb-0 sm:mr-6 py-5 px-8 leading-none items-center justify-center"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-75"><svg width="10" height="11" viewbox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 1.5L1 9.5" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9 8.83571V1.5H1.66429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
            @if ($elements['secondary_button'])
            <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn-secondary group inline-flex py-5 px-8 leading-none items-center justify-center border-1.5"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-75"><svg width="10" height="11" viewbox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 1.5L1 9.5" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9 8.83571V1.5H1.66429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
