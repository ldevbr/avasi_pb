<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['images'] && filled($data['images']))
  <div class="relative flex h-40 md:h-80 mb-20 md:mb-32">
    @foreach ($data['images'] as $item)
    <div class="w-1/2 md:w-2/3">
      @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-full w-full object-cover', 'placeholderClass' => 'h-full w-full object-cover'])
    </div>
    @endforeach
    </div>
  @endif
  <div class="relative container mx-auto px-4">
    <div class="max-w-2xl mx-auto">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="w-full md:w-3/5 px-4 mb-20 md:mb-0">
          <h2 class="mb-6 text-3xl uppercase text-(--b-heading) font-heading">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        <div class="w-full md:w-2/5 px-4 md:text-right">
          <div class="relative inline-block md:ml-auto">
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn inline-flex items-center py-4 px-6 transform"><x-slot:before><svg class="mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path></svg></x-slot:before></x-pb::button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
