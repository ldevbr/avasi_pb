<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="relative z-10 w-full lg:w-1/2 px-4 mb-20 lg:mb-0">
        <div class="max-w-md lg:max-w-xl mx-auto">
          <h2 class="font-heading text-4xl sm:text-5xl sm:text-6xl font-medium text-(--b-heading) tracking-tight mb-3">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="max-w-md text-lg text-(--b-text) mb-24">{{ $data['subtitle'] }}</p>
          @endif
          @if ($elements['stats'] && filled($data['stats']))
          <div class="flex flex-wrap">
            @foreach ($data['stats'] as $item)
            <div class="w-full lg:w-1/2 px-4 mb-10 pb-10 lg:mb-0 lg:pb-0 border-b lg:border-b-0 lg:border-r border-(--b-text)/20">
              <div class="flex items-center lg:justify-center">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block w-16 h-16', 'placeholderClass' => 'block w-16 h-16'])
                <div class="ml-6">
                  <span class="block text-4xl font-medium text-(--b-heading)">{{ $item['value'] }}</span>
                  <span class="sm:text-lg tracking-tight text-(--b-text)">{{ $item['label'] }}</span>
                </div>
              </div>
            </div>
            @endforeach
            </div>
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="relative w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'relative block w-full max-w-md xl:max-w-lg mx-auto lg:mr-0', 'placeholderClass' => 'relative block w-full max-w-md xl:max-w-lg mx-auto lg:mr-0 aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
