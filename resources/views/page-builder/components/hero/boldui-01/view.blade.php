<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['image'])
  <div class="relative w-2/3 ml-auto">
    <div class="absolute top-0 right-0 -mt-52 lg:-mt-0 -mr-64">
      <div class="transform rotate-45 md:-mt-20">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mt-40 lg:mt-0 transform -rotate-45 h-full w-full'])
      </div>
    </div>
  </div>
  @endif
  <div class="pb-container relative">
    <div class="flex py-24 lg:pb-52">
      <div class="w-full md:w-1/2 lg:mt-16">
        <div class="max-w-sm">
          <h2 class="pb-display mb-10 text-(--b-heading) uppercase">{{ $data['title'] }}</h2>
          <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn transform"><x-slot:before><svg class="mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path></svg></x-slot:before></x-pb::button>
        </div>
      </div>
    </div>
  </div>
  @if ($elements['logos'] && filled($data['logos']))
  <div class="relative border-t pb-8 lg:pb-6">
    <div class="pb-container">
      <div class="flex flex-wrap py-10 -mb-6 lg:-mb-4 -mx-4">
        @foreach ($data['logos'] as $item)
        <div class="w-1/2 lg:w-1/5 py-6 lg:py-4 px-4">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-8 w-32'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
  @endif
</div>
