<div class="overflow-hidden overflow-x-clip">
  <div>
    <div>
      <div class="pb-container">
        <div class="flex flex-wrap lg:items-center -m-8 mb-20">
          <div class="w-full md:w-1/2 p-8">
          </div>
          <div class="w-full md:w-1/2 p-8">
            <div class="md:max-w-lg">
              <h2 class="pb-display mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
              @if ($elements['items'] && filled($data['items']))
              @foreach ($data['items'] as $item)
              <p class="mb-8 text-(--b-heading)">{{ $item['text'] }}</p>
              @endforeach
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn mb-7'])
              </div>
          </div>
        </div>
      </div>
      @if ($elements['logos'] && filled($data['logos']))
      <div class="py-10 bg-(--b-accent) transform -rotate-2">
        <div class="flex flex-nowrap items-center -m-2 overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
          @foreach ($data['logos'] as $item)
          <div class="shrink-0 max-w-xs w-full p-2 snap-start">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
