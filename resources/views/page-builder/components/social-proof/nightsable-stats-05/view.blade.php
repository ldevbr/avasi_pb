<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading mb-20 text-7xl lg:text-8xl text-(--b-heading) tracking-8xl mx-auto">{{ $data['title'] }}</h2>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap -m-4">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/3 p-4">
        <div class="relative p-12 h-full bg-gradient-radial-dark overflow-hidden border border-(--b-text)/30 rounded-4xl">
          <div class="relative z-10">
            <h3 class="mb-6 text-7xl lg:text-8xl xl:text-9xl text-(--b-heading) tracking-4xl">{{ $item['title'] }}</h3>
            <p class="mb-20 text-(--b-heading)/60">{{ $item['text'] }}</p>
            <x-pb::button :pb="$pb" :button="$item['button']" class="group inline-flex items-center"><x-slot:after><svg class="transform group-hover:rotate-90 transition duration-300" width="13" height="12" viewbox="0 0 13 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.5 0.75L1 11.25" stroke="white" stroke-width="1.43182" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11.5 10.3781V0.75H1.87187" stroke="white" stroke-width="1.43182" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
          </div>
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
