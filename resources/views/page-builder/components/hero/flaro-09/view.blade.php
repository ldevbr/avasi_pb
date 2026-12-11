<div class="overflow-x-clip">
  <div class="overflow-hidden">
    <div class="container px-4 mx-auto">
      <div class="mb-16 relative bg-(--b-accent)/10 overflow-hidden rounded-3xl">
        <div class="relative z-20 flex flex-wrap items-end -m-8">
          <div class="w-full lg:w-1/2 p-20 lg:pr-0 lg:pl-28 lg:py-28">
            <h2 class="mb-7 text-6xl md:text-8xl xl:text-9xl font-bold font-heading tracking-px-n leading-none text-(--b-heading)">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="mb-10 text-lg text-(--b-heading) font-medium">{{ $data['subtitle'] }}</p>
            @endif
            <div class="mb-6 md:inline-block">
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn py-4 px-6 w-full font-semibold border ease-in-out'])
            </div>
            @if ($elements['items'] && filled($data['items']))
            <ul>
              @foreach ($data['items'] as $item)
              <li class="inline-flex text-sm text-(--b-text) font-medium">{{ $item['text'] }}</li>
              @endforeach
              </ul>
            @endif
          </div>
          @if ($elements['image'])
          <div class="w-full lg:w-1/2 p-8">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
          </div>
          @endif
        </div>
      </div>
      @if ($elements['note'] && filled($data['note']))
      <p class="mb-9 text-(--b-heading) text-center font-medium">{{ $data['note'] }}</p>
      @endif
      @if ($elements['logos'] && filled($data['logos']))
      <div class="flex flex-wrap justify-center items-center -m-8">
        @foreach ($data['logos'] as $item)
        <div class="w-auto p-8">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
