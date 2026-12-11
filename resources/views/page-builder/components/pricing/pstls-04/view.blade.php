<div class="overflow-x-clip">
  <div class="py-24 xl:pb-52 relative">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
    @endif
    <div class="container px-4 mx-auto relative">
      <div class="text-center max-w-2xl px-5 mx-auto">
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="leading-8">{{ $data['subtitle'] }}</p>
        @endif
      </div>
    </div>
  </div>
  <div class="pb-24 relative xl:-mt-32">
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap -mx-4 items-center">
        @if ($elements['items'] && filled($data['items']))
        <div class="hidden lg:block w-full lg:w-1/3 px-4 mb-16 lg:mb-0">
          <ul class="pt-24">
            @foreach ($data['items'] as $item)
            <li class="mb-6">
              <h5 class="text-xl font-heading text-(--b-heading)">{{ $item['text'] }}</h5>
            </li>
            @endforeach
            </ul>
        </div>
        @endif
        @foreach ($data['plans'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-12 md:mb-0">
          <div class="py-12 max-w-sm mx-auto bg-(--b-heading) text-(--b-background)">
            <div class="mb-14 px-12 flex flex-col items-center">
              <h2 class="text-3xl mb-4 text-(--b-background) font-heading">{{ $item['name'] }}</h2><span class="text-5xl text-(--b-background) font-heading">{{ $item['price'] }}</span>
            </div>
            <ul class="mb-12">
              @foreach ($pb->lines($item['features']) as $line)
              <li class="flex justify-center py-3 bg-(--b-heading) text-(--b-background)">
                <h5 class="text-xl text-(--b-background) font-heading">{{ $line }}</h5>
              </li>
              @endforeach
              </ul>
            <div class="px-8">@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary block w-full px-4 py-3 text-center font-bold'])</div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
