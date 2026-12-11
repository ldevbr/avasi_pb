<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    @if ($elements['badge'] && filled($data['badge']))
    <p class="uppercase text-(--b-accent) text-sm font-bold font-heading mb-6">{{ $data['badge'] }}</p>
    @endif
    <h1 class="text-4xl lg:text-5xl font-bold font-heading mb-6 max-w-md text-(--b-heading)">{{ $data['title'] }}</h1>
    <div class="flex flex-wrap mb-16 -mx-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full lg:w-1/2 p-4">
        <p class="text-(--b-text) text-lg">{{ $item['title'] }}</p>
      </div>
      @endforeach
      </div>
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full mb-16', 'placeholderClass' => 'w-full mb-16 aspect-[4/3]'])
    @endif
    <div class="flex justify-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full sm:w-auto h-16 inline-flex items-center justify-center text-center py-4 px-6 border shadow-sm font-bold font-heading'])</div>
  </div>
</div>
