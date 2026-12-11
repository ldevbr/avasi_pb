<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="px-8 md:px-16 rounded-sm">
      <div class="flex flex-wrap -mx-8">
        <div class="w-full lg:w-1/2 px-8 flex">
          <div class="my-auto">
            <h2 class="text-3xl lg:text-4xl font-semibold text-(--b-button-text)">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="mt-2 mb-6 text-(--b-button-text) leading-loose">{{ $data['subtitle'] }}</p>
            @endif
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block py-4 px-8 text-xs border font-semibold leading-none'])
          </div>
        </div>
        @if ($elements['images'] && filled($data['images']))
        <div class="w-full lg:w-1/2 px-8 mt-12 lg:mt-0">
          <div class="relative max-w-sm sm:max-w-md mx-auto">
            @foreach ($data['images'] as $item)
            <div class="absolute bg-(--b-accent)">
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'object-cover w-full h-full', 'placeholderClass' => 'object-cover w-full h-full'])
            </div>
            @endforeach
            </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
