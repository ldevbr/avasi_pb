<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center">
      <div class="mb-12 lg:mb-0 w-full lg:w-1/2">
        <div class="max-w-md">
          <h2 class="mb-4 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/2 flex flex-wrap -mx-2">
        @foreach ($data['logos'] as $item)
        <div class="mb-4 w-full lg:w-1/3 px-2">
          <div class="py-16 bg-(--b-surface) rounded-sm">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto h-6', 'placeholderClass' => 'mx-auto h-6 h-8 w-28'])
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
