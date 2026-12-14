<div class="overflow-x-clip">
  <div class="overflow-hidden">
    <div class="pb-container">
      <div class="pb-card mb-16 relative bg-(--b-accent)/10 overflow-hidden">
        <div class="relative z-20 flex flex-wrap items-end -m-8">
          <div class="w-full lg:w-1/2 p-20 lg:pr-0 lg:pl-28 lg:py-28">
            <h2 class="pb-display mb-7 text-(--b-heading)">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead mb-10 text-(--b-heading)">{{ $data['subtitle'] }}</p>
            @endif
            <div class="mb-6 md:inline-block">
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full ease-in-out'])
            </div>
            @if ($elements['items'] && filled($data['items']))
            <ul>
              @foreach ($data['items'] as $item)
              <li class="text-sm inline-flex text-(--b-text)">{{ $item['text'] }}</li>
              @endforeach
              </ul>
            @endif
          </div>
          @if ($elements['image'])
          <div class="w-full lg:w-1/2 p-8">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
          </div>
          @endif
        </div>
      </div>
      @if ($elements['note'] && filled($data['note']))
      <p class="mb-9 text-(--b-heading) text-center">{{ $data['note'] }}</p>
      @endif
      @if ($elements['logos'] && filled($data['logos']))
      <div class="flex flex-wrap justify-center items-center -m-8">
        @foreach ($data['logos'] as $item)
        <div class="w-auto p-8">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
