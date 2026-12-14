<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    <div class="pb-container relative z-10">
      <div class="flex flex-wrap items-end -m-8">
        <div class="relative z-10 w-full md:w-1/2 lg:w-7/12 p-8">
          <div class="md:max-w-xl">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="pb-eyebrow inline-block mb-2.5 text-(--b-accent)">{{ $data['badge'] }}</span>
            @endif
            <h1 class="pb-display mb-8 text-(--b-heading)">{{ $data['title'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead mb-10 text-(--b-heading) md:max-w-xs">{{ $data['subtitle'] }}</p>
            @endif
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
          </div>
        </div>
        <div class="w-full md:w-1/2 lg:w-5/12 p-8">
          <div class="relative mx-auto md:mr-0">
            @if ($elements['image'])
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
            @endif
            @if ($elements['images'] && filled($data['images']))
            <div class="absolute bottom-10 -right-40">
              @foreach ($data['images'] as $item)
              @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'relative -bottom-4 w-full aspect-[4/3] max-h-[40rem]'])
              @endforeach
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
