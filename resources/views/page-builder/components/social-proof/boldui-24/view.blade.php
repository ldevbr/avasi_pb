<div class="overflow-x-hidden overflow-x-clip">
  <div class="container mx-auto px-4 mb-16">
    <div class="max-w-xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-lg font-semibold text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-6 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
    </div>
  </div>
  <div class="flex flex-wrap">
    @foreach ($data['logos'] as $item)
    <div class="w-1/2 md:w-1/3 lg:w-1/6 h-40 md:h-60 border">
      <div class="flex h-full items-center justify-center">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-7', 'placeholderClass' => 'h-7 h-8 w-28'])
      </div>
    </div>
    @endforeach
    </div>
</div>
