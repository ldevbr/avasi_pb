<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="w-full lg:w-1/2">
      <div class="bg-(--b-background) rounded-4xl py-10 px-12 overflow-hidden">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-block text-(--b-text) font-semibold tracking-tight mb-4">{{ $data['badge'] }}</span>
        @endif
        <h6 class="text-5xl font-medium mb-20 md:mb-40 max-w-xs font-heading text-(--b-heading)">{{ $data['title'] }}</h6>
        <div class="flex items-center -m-7">
          @foreach ($data['logos'] as $item)
          <div class="shrink-0 p-7">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-9', 'placeholderClass' => 'h-9 h-8 w-28'])
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
