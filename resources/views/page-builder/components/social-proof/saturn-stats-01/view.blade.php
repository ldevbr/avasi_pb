<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/2 xl:w-2/5 px-4 mb-16 lg:mb-0">
          <div class="max-w-lg mx-auto lg:mx-0">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="inline-block py-1 px-3 mb-5 text-xs font-semibold text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
            @endif
            <h1 class="font-heading text-4xl sm:text-6xl md:text-7xl font-bold mb-5 text-(--b-heading)">{{ $data['title'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-xl text-(--b-text) font-semibold">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
        @if ($elements['image'])
        <div class="w-full lg:w-1/2 xl:w-3/5 px-4">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block max-w-4xl mx-auto lg:max-w-none lg:mt-20 xl:mt-0 w-full', 'placeholderClass' => 'block max-w-4xl mx-auto lg:max-w-none lg:mt-20 xl:mt-0 w-full aspect-[4/3]'])
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
