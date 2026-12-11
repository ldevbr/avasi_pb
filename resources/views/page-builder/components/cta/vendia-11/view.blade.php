<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-md mx-auto lg:max-w-none">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-2/3 mb-8 lg:mb-0 px-4">
          <div class="max-w-2xl">
            <h3 class="font-heading text-4xl sm:text-5xl font-bold text-transparent bg-clip-text bg-linear-to-r from-(--b-accent) via-(--b-accent) to-(--b-accent) mb-5 text-(--b-heading)">{{ $data['title'] }}</h3>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="max-w-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
        @if ($elements['images'] && filled($data['images']))
        <div class="w-full lg:w-1/3 px-4">
          <div class="flex lg:justify-end">
            @foreach ($data['images'] as $item)
            <span class="inline-block mr-5">
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block h-14', 'placeholderClass' => 'block h-14 w-full'])
            </span>
            @endforeach
            </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
