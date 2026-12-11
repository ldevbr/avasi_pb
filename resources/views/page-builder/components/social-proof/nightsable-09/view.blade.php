<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-20 md:max-w-4xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-7xl lg:text-8xl text-(--b-heading) tracking-7xl lg:tracking-8xl">{{ $data['title'] }}</h2>
    </div>
    <div class="md:max-w-7xl border border-(--b-text)/20 mx-auto">
      <div class="flex flex-wrap">
        @foreach ($data['logos'] as $item)
        <div class="flex items-center justify-center w-full md:w-1/2 lg:w-1/5 border-b md:border-r border-(--b-text)/20">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
