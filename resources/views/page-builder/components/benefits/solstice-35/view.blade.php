<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex items-end justify-between flex-wrap gap-4 mb-16">
      <div>
        @foreach ($data['benefits'] as $item)
        <p class="uppercase text-(--b-accent) text-sm font-bold font-heading mb-6">{{ $item['title'] }}</p>
        @endforeach
        <h1 class="text-4xl lg:text-5xl font-bold font-heading mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
        </div>
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full sm:w-auto h-14 inline-flex items-center justify-center text-center py-4 px-6 border shadow-sm font-bold font-heading'])
    </div>
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
    @endif
  </div>
</div>
