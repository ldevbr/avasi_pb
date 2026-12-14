  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-3">
      @foreach ($data['items'] as $item)
      <div class="w-full sm:w-1/2 md:w-1/3 p-3">
        <div class="pb-card px-5 py-3.5 h-full bg-(--b-background) border">
          <div class="flex flex-wrap items-center justify-between -m-1">
            <div class="w-auto p-1">
              <p class="pb-heading text-(--b-text)">{{ $item['title'] }}</p>
            </div>
            <div class="w-auto p-1">
              <x-pb::button :pb="$pb" :button="$item['button']" class="pb-link inline-flex"><x-slot:after><svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.6668 6L8.00016 10.6667L3.3335 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
            </div>
          </div>
          <div class="flex flex-wrap justify-between -m-1">
            <div class="w-full sm:w-5/12 p-1">
              <h3 class="mb-1 text-(--b-heading)">{{ $item['text'] }}</h3>
            </div>
            <div class="w-full sm:w-7/12 p-1">
              <div class=""></div>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
