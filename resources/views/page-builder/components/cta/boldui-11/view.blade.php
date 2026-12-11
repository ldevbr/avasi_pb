<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 pt-40 lg:pt-64 pb-40">
    @if ($elements['image'])
    <div class="hidden md:block absolute top-0 right-0 -mr-64 h-128 clip-path-2 transform rotate-45">
      @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-128 w-full transform -rotate-45 object-cover', 'placeholderClass' => 'h-128 w-full transform -rotate-45 object-cover'])
    </div>
    @endif
    <div class="relative container mx-auto px-4">
      @if ($elements['image_2'])
      <div class="hidden lg:block absolute -bottom-1/2 left-0 h-64 ml-40 -mb-24 clip-path transform rotate-45">
        @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-64 transform -rotate-45 object-cover', 'placeholderClass' => 'w-64 transform -rotate-45 object-cover aspect-[4/3]'])
      </div>
      @endif
      <div class="relative z-10 max-w-xl mx-auto text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="text-lg font-semibold text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="mt-4 mb-8 text-3xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn inline-flex items-center py-4 px-6 transform"><x-slot:before><svg class="mr-3" width="16" height="9" viewbox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path></svg></x-slot:before></x-pb::button>
      </div>
    </div>
  </div>
  @if ($elements['images'] && filled($data['images']))
  @foreach ($data['images'] as $item)
  <div class="absolute top-0 left-0 -ml-64 h-128 clip-path-2 transform rotate-45">
    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-128 w-full transform -rotate-45 object-cover', 'placeholderClass' => 'h-128 w-full transform -rotate-45 object-cover'])
  </div>
  @endforeach
  @endif
  </div>
