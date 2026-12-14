<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="relative flex flex-wrap -mx-4 items-start">
      <div class="w-full lg:w-1/2 2xl:w-2/5 px-4 mb-20">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow text-transparent bg-clip-text bg-linear-to-br from-(--b-accent) to-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="pb-display max-w-lg lg:max-w-md 2xl:max-w-none mt-7 mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead mb-12 lg:mb-24 text-(--b-heading) opacity-90">{{ $data['subtitle'] }}</p>
        @endif
        <div class="mb-12 lg:mb-40">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])</div>
        @if ($elements['images'] && filled($data['images']))
        <div class="flex flex-wrap">
          @foreach ($data['images'] as $item)
          <span class="mb-3 sm:mb-0 mr-4">
            @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-16 xl:h-20 w-full'])
          </span>
          @endforeach
          </div>
        @endif
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 2xl:w-3/5 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full h-full'])
      </div>
      @endif
    </div>
  </div>
</div>
