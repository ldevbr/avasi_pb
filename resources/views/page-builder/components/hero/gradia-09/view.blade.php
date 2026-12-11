<div class="relative background-animate overflow-hidden overflow-x-clip">
  <div class="relative z-10 container mx-auto px-4">
    <div class="flex flex-wrap items-center -m-6">
      <div class="w-full lg:w-1/2 p-6">
        <div class="lg:max-w-xl">
          <h1 class="mb-8 font-heading text-8xl md:text-9xl text-(--b-heading) font-bold">{{ $data['title'] }}</h1>
          @if ($elements['items'] && filled($data['items']))
          @foreach ($data['items'] as $item)
          <p class="mb-10 text-(--b-text) text-xl">{{ $item['text'] }}</p>
          @endforeach
          @endif
          @if ($elements['logos'] && filled($data['logos']))
          <div class="flex flex-wrap -m-2.5 mb-20">
            @foreach ($data['logos'] as $item)
            <div class="w-auto p-2.5"><span>@include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])</span></div>
            @endforeach
            </div>
          @endif
          <div class="flex items-center">
            <div class="flex items-center mr-2"></div>
            @if ($elements['items_2'] && filled($data['items_2']))
            <div class="flex items-center">
              @foreach ($data['items_2'] as $item)
              <p class="mr-1.5 font-heading font-medium text-base text-(--b-heading)">{{ $item['text'] }}</p>
              @endforeach
              </div>
            @endif
          </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 p-6">@include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block mx-auto w-full', 'placeholderClass' => 'block mx-auto w-full aspect-[4/3]'])</div>
      @endif
    </div>
  </div>
</div>
