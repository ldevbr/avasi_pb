<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="sm:flex mb-32">
      @if ($elements['link'])
      @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block w-full sm:w-auto sm:mr-24 md:mr-40 mb-2 sm:mb-0'])
      @endif
      @if ($elements['link_2'])
      @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-block w-full sm:w-auto sm:mr-auto mb-2 sm:mb-0'])
      @endif
      @if ($elements['link_3'])
      @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'inline-block w-full sm:w-auto'])
      @endif
    </div>
    <div class="max-w-5xl mx-auto mb-32 text-center">
      <h2 class="font-heading text-4xl md:text-5xl xl:text-6xl mb-10 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['note'] && filled($data['note']))
      <p class="text-(--b-background) font-light">{{ $data['note'] }}</p>
      @endif
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap justify-center items-end -mx-4 -mb-16">
      @foreach ($data['items'] as $item)
      <div class="w-full sm:w-auto px-4 mb-16">
        <div class="max-w-xs mx-auto px-10">
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block mx-auto mb-16 w-full', 'placeholderClass' => 'block mx-auto mb-16 w-full aspect-[4/3]'])
          <div class="relative h-10 text-center">
            <div class="absolute top-0 right-1/2 transform translate-x-1/2 -mt-3 text-(--b-heading)">
              <svg width="14" height="12" viewbox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6.16137 1.29115C6.55567 0.684092 7.44433 0.684092 7.83863 1.29115L13.7909 10.4553C14.223 11.1206 13.7456 12 12.9523 12H1.04771C0.254427 12 -0.22302 11.1206 0.209087 10.4553L6.16137 1.29115Z" fill="currentColor"></path>
              </svg>
            </div>
            <span class="block py-1 px-4 bg-(--b-heading) rounded-full text-(--b-background)">{{ $item['text'] }}</span>
          </div>
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
