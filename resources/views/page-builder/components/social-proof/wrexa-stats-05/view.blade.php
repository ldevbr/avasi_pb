  @if ($elements['stats'] && filled($data['stats']))
  <div class="relative overflow-hidden overflow-x-clip">
  <div>
    <div class="pb-container">
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['stats'] as $item)
        <div class="w-full md:w-1/2 px-4 mb-20">
          <div class="max-w-xs mx-auto px-10">
            <div class="flex w-26 h-26 mb-12 items-center justify-center rounded-full bg-(--b-background)">
              <span class="pb-stat">{{ $item['value'] }}</span>
            </div>
            <h4 class="mb-6 text-(--b-heading)">{{ $item['label'] }}</h4>
            <p class="mb-14">{{ $item['extra_text'] }}</p>
            <x-pb::button :pb="$pb" :button="$item['button']" class="pb-link inline-flex items-center"><x-slot:before><svg width="14" height="11" viewbox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M7.89471 0L6.81484 0.972812L11.0771 4.8125L0 4.8125L0 6.1875L11.0771 6.1875L6.81484 10.0272L7.89471 11L14 5.5L7.89471 0Z" fill="currentColor"></path></svg></x-slot:before></x-pb::button>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
  @endif
