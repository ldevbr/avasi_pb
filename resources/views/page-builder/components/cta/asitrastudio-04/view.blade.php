<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="lg:max-w-3xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="block mb-4 text-sm text-(--b-heading)">{{ $data['badge'] }}</span>
      @endif
      <h1 class="font-heading text-5xl sm:text-8xl xl:text-9xl text-(--b-heading) tracking-tighter mb-8">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="max-w-xl mx-auto mb-10">
        <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
      </div>
      @endif
      <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn group inline-flex py-5 px-8 font-medium leading-none items-center justify-center"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-75"><svg width="10" height="11" viewbox="0 0 10 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 1.5L1 9.5" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9 8.83571V1.5H1.66429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
    </div>
  </div>
</div>
