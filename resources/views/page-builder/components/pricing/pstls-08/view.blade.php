<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="max-w-xl mx-auto mb-16 text-center">
      <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="leading-8 text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-4 items-center">
      @foreach ($data['plans'] as $item)
      <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
        <div class="p-12 max-w-md mx-auto bg-(--b-background)">
          <div class="flex mb-12 items-end justify-between">
            <h2 class="text-4xl font-heading text-(--b-heading)">{{ $item['name'] }}</h2>
            <h5 class="text-xl font-bold text-(--b-accent)">{{ $item['price'] }}</h5>
          </div>
          <ul class="mb-10">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="flex items-center mb-2"><span class="leading-8 text-(--b-heading)">{{ $line }}</span></li>
            @endforeach
            </ul>@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary block w-full px-4 py-3 text-center font-bold'])
        </div>
      </div>
      @endforeach
      <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
        <div class="p-12 max-w-md mx-auto bg-(--b-background)">
          <div class="flex mb-12 items-end justify-between">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h2 class="text-4xl font-heading text-(--b-heading)">{{ $data['extra_text'] }}</h2>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <h5 class="text-xl font-bold text-(--b-accent)">{{ $data['extra_text_2'] }}</h5>
            @endif
          </div>
          @if ($elements['items'] && filled($data['items']))
          <ul class="mb-10">
            @foreach ($data['items'] as $item)
            <li class="flex items-center mb-2"><span class="leading-8 text-(--b-heading)">{{ $item['text'] }}</span></li>
            @endforeach
            </ul>
          @endif@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary block w-full px-4 py-3 text-center font-bold'])
        </div>
      </div>
      </div>
  </div>
</div>
