<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    <div class="relative z-10 container px-4 mx-auto">
      <div class="flex flex-wrap lg:items-center -m-8">
        <div class="w-full md:w-1/2 p-8">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="inline-block mb-2.5 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
          @endif
          <h1 class="font-heading mb-10 text-7xl lg:text-8xl xl:text-9xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h1>
          <div class="flex flex-wrap -m-2 mb-12">
            <div class="w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-8 py-4 tracking-tighter border-2'])</div>
            @if ($elements['secondary_button'])
            <div class="w-auto p-2">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block px-8 py-4 tracking-tighter border-2'])</div>
            @endif
          </div>
          @if ($elements['note'] && filled($data['note']))
          <p class="text-lg text-(--b-heading) md:max-w-xs">{{ $data['note'] }}</p>
          @endif
        </div>
        @if ($elements['image'])
        <div class="w-full md:w-1/2 p-8">
          <div class="mx-auto md:mr-0">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
