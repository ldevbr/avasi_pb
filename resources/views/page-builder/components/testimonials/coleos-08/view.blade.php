<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-2xl lg:max-w-3xl mx-auto mb-16 text-center">
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <p class="text-sm text-(--b-text) mb-4 uppercase">{{ $item['text'] }}</p>
      @endforeach
      @endif
      <h1 class="pb-title text-(--b-heading) mb-10 max-w-2xl mx-auto">{{ $data['title'] }}</h1>
      </div>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['testimonials'] as $item)
      <div class="p-4 w-full md:w-1/2 lg:w-1/3">
        <div class="pb-card bg-(--b-accent)/10 p-8">
          <p class="pb-quote text-(--b-text) mb-4">{{ $item['quote'] }}</p>
          @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'h-12 w-12 rounded-full mb-2'])
          <h2 class="pb-heading text-(--b-heading)">{{ $item['name'] }}</h2>
          <p class="text-(--b-text)">{{ $item['role'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
