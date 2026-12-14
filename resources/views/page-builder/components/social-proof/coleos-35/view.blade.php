<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    @if ($elements['items'] && filled($data['items']))
    @foreach ($data['items'] as $item)
    <p class="text-sm text-(--b-text) text-center mb-6 uppercase">{{ $item['text'] }}</p>
    @endforeach
    @endif
    <h1 class="pb-title text-(--b-heading) mb-6 text-center max-w-2xl mx-auto">{{ $data['title'] }}</h1>
    <div class="pb-card border border-(--b-text)/20">
      <div class="flex flex-wrap">
        @foreach ($data['logos'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/6">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
