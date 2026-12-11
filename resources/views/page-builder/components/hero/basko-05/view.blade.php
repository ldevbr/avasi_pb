<div class="overflow-hidden overflow-x-clip">
  <div>
    <div>
      <div class="container px-4 mx-auto">
        <div class="flex flex-wrap lg:items-center -m-8 mb-20">
          <div class="w-full md:w-1/2 p-8">
          </div>
          <div class="w-full md:w-1/2 p-8">
            <div class="md:max-w-lg">
              <h2 class="font-heading mb-6 text-6xl md:text-7xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h2>
              @if ($elements['items'] && filled($data['items']))
              @foreach ($data['items'] as $item)
              <p class="mb-8 text-(--b-heading)">{{ $item['text'] }}</p>
              @endforeach
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block mb-7 px-5 py-4 font-semibold tracking-tight'])
              </div>
          </div>
        </div>
      </div>
      @if ($elements['logos'] && filled($data['logos']))
      <div class="py-10 bg-(--b-accent) transform -rotate-2">
        <div class="flex flex-nowrap items-center justify-center -m-2">
          @foreach ($data['logos'] as $item)
          <div class="shrink-0 max-w-xs w-full p-2">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
