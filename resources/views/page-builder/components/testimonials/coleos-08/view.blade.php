<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl lg:max-w-3xl mx-auto mb-16 text-center">
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <p class="text-(--b-text) text-xs font-bold mb-4 uppercase">{{ $item['text'] }}</p>
      @endforeach
      @endif
      <h1 class="text-(--b-heading) text-4xl md:text-5xl font-semibold mb-10 max-w-2xl mx-auto leading-none font-heading">{{ $data['title'] }}</h1>
      </div>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['testimonials'] as $item)
      <div class="p-4 w-full md:w-1/2 lg:w-1/3">
        <div class="bg-(--b-accent)/10 rounded-xl p-8">
          <p class="text-(--b-text) leading-6 mb-4">{{ $item['quote'] }}</p>
          @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'h-12 w-12 rounded-full mb-2', 'placeholderClass' => 'h-12 w-12 rounded-full mb-2 size-10'])
          <h2 class="text-(--b-heading) text-xl font-semibold">{{ $item['name'] }}</h2>
          <p class="text-(--b-text)">{{ $item['role'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
