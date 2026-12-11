<div class="overflow-x-clip">
  <div class="relative">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="container px-4 mx-auto relative">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="w-full lg:w-1/2 px-4">
          <div class="max-w-lg">
            <h1 class="font-heading text-5xl sm:text-6xl md:text-7xl xl:text-8xl text-(--b-heading) mb-20">{{ $data['title'] }}</h1>
            <div>
              <x-pb::button :pb="$pb" :button="$data['button']" class="inline-flex mb-20 items-center text-(--b-heading)"><x-slot:after><svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.9983 2.97487L12.8444 2.94712L12.9539 11.4487L1.76433 0.259107L0.261729 1.76171L11.4513 12.9513L2.94974 12.8418L2.97749 14.9957L15.1552 15.1525L14.9983 2.97487Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
            </div>
          </div>
        </div>
        @if ($elements['images'] && filled($data['images']))
        <div class="w-full lg:w-1/2 px-4 order-last lg:order-none">
          <div class="flex flex-wrap -mx-2">
            @foreach ($data['images'] as $item)
            <div class="w-1/2 px-2">
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block mx-auto mt-20 w-full', 'placeholderClass' => 'block mx-auto mt-20 w-full aspect-[4/3]'])
            </div>
            @endforeach
            </div>
        </div>
        @endif
        @if ($elements['secondary_button'])
        <div class="w-full mt-16 mb-24 px-4 text-center">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-block w-full sm:w-auto px-20 py-4 text-center font-medium'])</div>
        @endif
      </div>
    </div>
  </div>
</div>
