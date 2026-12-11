<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative">
    @if ($elements['images'] && filled($data['images']))
    @foreach ($data['images'] as $item)
    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'hidden lg:block absolute top-0 right-0 h-full', 'placeholderClass' => 'hidden lg:block absolute top-0 right-0 h-full w-full'])
    @endforeach
    @endif
    <div class="container px-4 mx-auto">
      <div class="relative">
        <div class="max-w-lg mx-auto lg:mx-0">
          <div class="inline-flex items-center mb-8">
            <span class="inline-block mr-6">
              <svg width="32" height="32" viewbox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="32" height="32" rx="16" fill="currentColor"></rect><rect x="22.9492" y="9.63605" width="2" height="16" rx="1" transform="rotate(45 22.9492 9.63605)" fill="white"></rect><rect x="7.62891" y="17.0431" width="2" height="7.57417" rx="1" transform="rotate(-45 7.62891 17.0431)" fill="white"></rect></svg>
            </span>
            @if ($elements['badge'] && filled($data['badge']))
            <span class="uppercase text-(--b-heading) font-medium">{{ $data['badge'] }}</span>
            @endif
          </div>
          <h1 class="text-7xl sm:text-8xl sm:text-9xl 2xl:text-9xl font-heading mb-18 text-(--b-heading)">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-xl mb-18">{{ $data['subtitle'] }}</p>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <span class="group relative inline-block h-16 w-full sm:w-40 bg-(--b-heading) rounded-sm text-(--b-background)">
            <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
              <div class="flex h-full w-full items-center justify-center bg-(--b-background) border-2 border-(--b-text)/20 rounded-sm">
                <span class="text-base font-semibold uppercase">{{ $data['extra_text'] }}</span>
              </div>
            </div>
          </span>
          @endif
        </div>
      </div>
    </div>
    </div>
</div>
