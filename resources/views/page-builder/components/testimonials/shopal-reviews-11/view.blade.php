<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-6xl mx-auto">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
          <div class="max-w-md mx-auto">
            @if ($elements['badge'] && filled($data['badge']))
            <h5 class="text-xl font-black mb-1 text-(--b-heading)">{{ $data['badge'] }}</h5>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span class="font-bold text-(--b-heading)">{{ $data['extra_text'] }}</span>
            @endif
            <h3 class="text-3xl lg:text-4xl font-black my-14 text-(--b-heading)">{{ $data['title'] }}</h3>
            <div class="flex items-center">
            </div>
          </div>
        </div>
        @if ($elements['images'] && filled($data['images']))
        <div class="w-full lg:w-1/2 px-4">
          <div class="flex items-center">
            <div class="sm:shrink-0 relative py-16 sm:pl-20">
              <div class="overflow-hidden">
                <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                  @foreach ($data['images'] as $item)
                  <div class="relative shrink-0 max-w-full p-3 snap-start">
                    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'relative img-fluid h-80 sm:h-100 w-full sm:w-auto border-2 border-(--b-text)/20 shadow-sm rounded-md object-cover', 'placeholderClass' => 'relative img-fluid h-80 sm:h-100 w-full sm:w-auto border-2 border-(--b-text)/20 shadow-sm rounded-md object-cover'])
                  </div>
                  @endforeach
                  </div>
              </div>
            </div>
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
