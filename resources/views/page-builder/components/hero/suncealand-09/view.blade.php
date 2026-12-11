<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative md:px-8 overflow-hidden">
    @if ($elements['images'] && filled($data['images']))
    @foreach ($data['images'] as $item)
    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'hidden lg:block absolute top-0 right-0 w-48 xl:w-60 h-48 xl:h-60 mt-32 mr-60 xl:mr-112', 'placeholderClass' => 'hidden lg:block absolute top-0 right-0 w-48 xl:w-60 h-48 xl:h-60 mt-32 mr-60 xl:mr-112'])
    @endforeach
    @endif
    <div class="container px-4 mx-auto">
      <div class="max-w-lg mx-auto lg:mx-0 mb-24 lg:mb-44 md:pl-8">
        <h1 class="text-6xl sm:text-8xl md:text-9xl 2xl:text-9xl font-heading mb-20 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-xl mb-24">{{ $data['subtitle'] }}</p>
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
      @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
      <div class="max-w-lg lg:max-w-none mx-auto text-center">
        <p class="text-xs text-(--b-heading) uppercase">{{ $data['extra_text_2'] }}</p>
      </div>
      @endif
    </div>
    @if ($elements['images_2'] && filled($data['images_2']))
    <div class="relative hidden md:block lg:hidden mt-24">
      @foreach ($data['images_2'] as $item)
      @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'absolute top-0 right-0 w-48 h-48 mr-88', 'placeholderClass' => 'absolute top-0 right-0 w-48 h-48 mr-88'])
      @endforeach
      </div>
    @endif
  </div>
</div>
