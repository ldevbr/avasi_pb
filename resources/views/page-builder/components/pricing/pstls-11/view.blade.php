<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="text-center max-w-2xl px-5 mx-auto mb-24">
      <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="leading-8 text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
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
        <div class="py-12 max-w-sm mx-auto bg-(--b-background)">
          <div class="mb-14 px-12 flex flex-col items-center">
            <h2 class="text-3xl mb-4 text-(--b-heading) font-heading">{{ $item['name'] }}</h2>
            <h1 class="text-5xl text-(--b-heading) font-heading">{{ $item['price'] }}</h1>
          </div>
          <ul class="mb-12">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="flex justify-center py-3 bg-(--b-surface)">
              <h5 class="text-xl font-heading text-(--b-heading)">{{ $line }}</h5>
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
