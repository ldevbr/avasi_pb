<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block mb-4 text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title mb-20 text-(--b-heading) mx-auto">{{ $data['title'] }}</h2>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap -m-4">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/3 p-4">
        <div class="pb-card relative p-12 h-full overflow-hidden border border-(--b-text)/30">
          <div class="relative z-10">
            <h3 class="pb-heading mb-6 text-(--b-heading)">{{ $item['title'] }}</h3>
            <p class="mb-20 text-(--b-heading)/60">{{ $item['text'] }}</p>
            <x-pb::button :pb="$pb" :button="$item['button']" class="pb-link group inline-flex items-center"><x-slot:after><svg class="transform group-hover:rotate-90 transition duration-300" width="13" height="12" viewbox="0 0 13 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.5 0.75L1 11.25" stroke="white" stroke-width="1.43182" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11.5 10.3781V0.75H1.87187" stroke="white" stroke-width="1.43182" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
          </div>
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
