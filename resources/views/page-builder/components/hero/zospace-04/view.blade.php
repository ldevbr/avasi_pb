<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="relative flex flex-wrap -mx-4 items-start">
      <div class="w-full lg:w-1/2 2xl:w-2/5 px-4 mb-20 mb:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="text-xl lg:text-2xl font-bold text-transparent bg-clip-text bg-linear-to-br from-(--b-accent) to-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="max-w-lg lg:max-w-md 2xl:max-w-none mt-7 mb-12 mb:mb-20 text-6xl lg:text-7xl 2xl:text-9xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-12 lg:mb-24 text-lg text-(--b-heading) opacity-90">{{ $data['subtitle'] }}</p>
        @endif
        <div class="mb-12 lg:mb-40">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-12 py-5 text-lg font-bold'])</div>
        @if ($elements['images'] && filled($data['images']))
        <div class="flex flex-wrap">
          @foreach ($data['images'] as $item)
          <span class="mb-3 sm:mb-0 mr-4">
            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-16 xl:h-20', 'placeholderClass' => 'h-16 xl:h-20 w-full'])
          </span>
          @endforeach
          </div>
        @endif
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 2xl:w-3/5 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full h-full object-contain', 'placeholderClass' => 'w-full h-full object-contain'])
      </div>
      @endif
    </div>
  </div>
</div>
