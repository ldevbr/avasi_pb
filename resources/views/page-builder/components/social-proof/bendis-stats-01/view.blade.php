  @if ($elements['stats'] && filled($data['stats']))
  <div class="overflow-x-clip">
  <div class="pb-container">
    <div class="p-16">
      <div class="flex flex-wrap items-center -mx-10 -mb-10">
        @foreach ($data['stats'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/4 px-10 mb-10 text-center">
          <span>
            <svg class="mx-auto mb-6 text-(--b-accent) h-8 w-8" viewbox="0 0 32 32" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
              <path d="M16 -0.0533447L0 15.7333L16 31.52L32 15.7333L16 -0.0533447ZM3.7708 15.7333L16 3.66718L21.172 8.77022L19.2864 10.6307L16 7.38888L7.5428 15.7333L10.828 18.9759L8.9424 20.8364L3.7708 15.7333ZM20.6876 15.7333L16 20.3596L11.3136 15.7333L16 11.1094L20.6876 15.7333ZM10.828 22.6968L12.7136 20.8364L16 24.0778L24.4584 15.7333L21.172 12.4907L23.0576 10.6303L28.2292 15.7333L16 27.7995L10.828 22.6968Z"></path>
            </svg>
          </span>
          <h3 class="pb-stat mb-3 text-(--b-accent)">{{ $item['value'] }}</h3>
          <p class="text-sm uppercase text-(--b-text)">{{ $item['label'] }}</p>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
  @endif
