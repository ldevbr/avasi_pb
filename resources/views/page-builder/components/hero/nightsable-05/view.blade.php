<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    <div class="pb-container relative z-10">
      <div class="flex flex-wrap lg:items-center -m-8">
        <div class="w-full md:w-1/2 p-8">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow inline-block mb-2.5 text-(--b-accent)">{{ $data['badge'] }}</span>
          @endif
          <h1 class="pb-display mb-10 text-(--b-heading)">{{ $data['title'] }}</h1>
          <div class="flex flex-wrap -m-2 mb-12">
            <div class="w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])</div>
            @if ($elements['secondary_button'])
            <div class="w-auto p-2">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary'])</div>
            @endif
          </div>
          @if ($elements['note'] && filled($data['note']))
          <p class="text-(--b-heading) md:max-w-xs">{{ $data['note'] }}</p>
          @endif
        </div>
        @if ($elements['image'])
        <div class="w-full md:w-1/2 p-8">
          <div class="mx-auto md:mr-0">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
