<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="mb-9 block font-medium uppercase tracking-widest text-center text-xs leading-4 text-(--b-text)">{{ $data['badge'] }}</span>
    @endif
    <h2 class="mb-16 font-heading font-medium text-center text-6xl text-(--b-heading) leading-relaxed">{{ $data['title'] }}</h2>
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap -mx-2">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 xl:w-1/5 px-2 mb-6 xl:mb-0">
        <div class="flex items-center py-4 px-5 bg-(--b-surface)/20 rounded-full">
          <div class="flex items-center justify-center bg-(--b-heading) w-16 h-16 rounded-4xl shadow-xs text-(--b-background)">
            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-8', 'placeholderClass' => 'h-8 w-full'])
          </div>
          <p class="ml-6 text-xl font-heading font-medium text-(--b-background)/70">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
