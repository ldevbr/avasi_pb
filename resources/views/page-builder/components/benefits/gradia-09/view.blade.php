<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4 mb-12">
    @if ($elements['badge'] && filled($data['badge']))
    <p class="mb-5 font-heading text-xs text-(--b-text) font-semibold text-center uppercase tracking-px">{{ $data['badge'] }}</p>
    @endif
    <h2 class="mb-20 max-w-2xl mx-auto font-heading font-bold text-center text-6xl sm:text-7xl text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -m-7">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/3 p-7">
        <div class="h-full p-0.5 bg-gradient-cyan rounded-10 transform hover:-translate-y-3 transition ease-out duration-1000">
          <div class="h-full p-8 bg-(--b-background) rounded-lg">@include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'relative -left-2 mb-12 w-full', 'placeholderClass' => 'relative -left-2 mb-12 w-full aspect-[4/3]'])
            <h3 class="mb-5 font-heading font-bold text-(--b-heading) text-xl">{{ $item['title'] }}</h3>
            <p class="text-(--b-text)">{{ $item['text'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
