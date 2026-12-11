<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-wrap items-center -mx-4 mb-24">
        @if ($elements['image'])
        <div class="w-full lg:w-1/2 px-4 order-last lg:order-first">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block max-w-lg mx-auto lg:mx-0 w-full', 'placeholderClass' => 'block max-w-lg mx-auto lg:mx-0 w-full aspect-[4/3]'])
        </div>
        @endif
        <div class="w-full lg:w-1/2 px-4 mb-24 lg:mb-0">
          <div class="max-w-lg mx-auto lg:mr-0">
            <h1 class="font-heading text-4xl sm:text-6xl font-bold text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
            @foreach ($data['benefits'] as $item)
            <p class="max-w-md text-(--b-text) mb-20">{{ $item['title'] }}</p>
            @endforeach
            <div class="flex items-center">
              @if ($elements['image_2'])
              @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              @endif
              <div class="ml-4">
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <span class="font-semibold">{{ $data['subtitle'] }}</span>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <span class="block text-sm text-(--b-text)">{{ $data['extra_text'] }}</span>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
