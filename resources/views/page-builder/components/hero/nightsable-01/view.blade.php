<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    <div class="relative z-10 container px-4 mx-auto">
      <div class="flex flex-wrap items-end -m-8">
        <div class="relative z-10 w-full md:w-1/2 lg:w-7/12 p-8">
          <div class="md:max-w-xl">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="inline-block mb-2.5 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
            @endif
            <h1 class="font-heading mb-8 text-7xl lg:text-8xl xl:text-9xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="mb-10 text-lg text-(--b-heading) md:max-w-xs">{{ $data['subtitle'] }}</p>
            @endif
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-8 py-4 tracking-tighter'])
          </div>
        </div>
        <div class="w-full md:w-1/2 lg:w-5/12 p-8">
          <div class="relative mx-auto md:mr-0">
            @if ($elements['image'])
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
            @endif
            @if ($elements['images'] && filled($data['images']))
            <div class="absolute bottom-10 -right-40">
              @foreach ($data['images'] as $item)
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'relative -bottom-4 w-full', 'placeholderClass' => 'relative -bottom-4 w-full aspect-[4/3]'])
              @endforeach
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
