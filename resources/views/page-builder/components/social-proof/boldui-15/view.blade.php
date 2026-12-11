<div class="overflow-x-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="mb-8 max-w-xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-lg font-semibold text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-6 text-2xl text-(--b-heading) uppercase font-heading">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['logos'] as $item)
      <div class="w-full sm:w-1/2 md:w-1/3 lg:w-1/6 px-4">
        <div class="relative h-64 w-full flex items-center justify-center">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'h-6', 'placeholderClass' => 'h-6 h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
