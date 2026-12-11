<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-20 md:max-w-4xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-7xl lg:text-8xl text-(--b-heading) tracking-7xl lg:tracking-8xl">{{ $data['title'] }}</h2>
    </div>
    <div class="md:max-w-7xl mx-auto">
      <div class="flex flex-wrap -m-3">
        @foreach ($data['logos'] as $item)
        <div class="p-3 w-full md:w-1/2 lg:w-1/5">
          <div class="relative flex items-center justify-center border border-(--b-text)/20 overflow-hidden rounded-3xl">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'relative', 'placeholderClass' => 'relative h-8 w-28'])
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
