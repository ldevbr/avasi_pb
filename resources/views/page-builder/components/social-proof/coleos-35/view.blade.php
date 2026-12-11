<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    @if ($elements['items'] && filled($data['items']))
    @foreach ($data['items'] as $item)
    <p class="text-(--b-text) text-xs font-bold text-center mb-6 uppercase tracking-widest">{{ $item['text'] }}</p>
    @endforeach
    @endif
    <h1 class="text-(--b-heading) font-heading text-3xl lg:text-5xl font-semibold mb-6 text-center max-w-2xl mx-auto">{{ $data['title'] }}</h1>
    <div class="border border-(--b-text)/20 rounded-xl">
      <div class="flex flex-wrap">
        @foreach ($data['logos'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/6">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
