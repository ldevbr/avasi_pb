<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 pt-40 lg:pt-64 pb-40">
    @if ($elements['image'])
    <div class="hidden md:block absolute top-0 right-0 -mr-64 h-128 transform rotate-45">
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'h-128 w-full transform -rotate-45'])
    </div>
    @endif
    <div class="pb-container relative">
      @if ($elements['image_2'])
      <div class="hidden lg:block absolute -bottom-1/2 left-0 h-64 ml-40 -mb-24 transform rotate-45">
        @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'w-64 transform -rotate-45 aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
      <div class="relative z-10 max-w-xl mx-auto text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="pb-title mt-4 mb-8 text-(--b-heading) uppercase">{{ $data['title'] }}</h2>
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn transform"><x-slot:before><svg class="mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path></svg></x-slot:before></x-pb::button>
      </div>
    </div>
  </div>
  @if ($elements['images'] && filled($data['images']))
  @foreach ($data['images'] as $item)
  <div class="absolute top-0 left-0 -ml-64 h-128 transform rotate-45">
    @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-128 w-full transform -rotate-45'])
  </div>
  @endforeach
  @endif
  </div>
