<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4 mb-12">
    <h2 class="mb-6 max-w-xl mx-auto font-heading font-bold text-center text-6xl sm:text-7xl text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="mb-16 max-w-lg mx-auto text-center text-(--b-text) text-lg">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap -m-8">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/3 p-8"><span class="group">
          <div class="mb-9 overflow-hidden rounded-2xl">@include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'transform hover:scale-110 w-full transition ease-out duration-500', 'placeholderClass' => 'transform hover:scale-110 w-full transition ease-out duration-500 aspect-[4/3]'])</div>
          <h3 class="mb-4 font-heading font-bold text-(--b-heading) text-xl group-hover:underline">{{ $item['title'] }}</h3>
          <p class="mb-5 text-(--b-text) text-base">{{ $item['text'] }}</p></span><span class="group inline-block font-heading font-medium text-(--b-heading) hover:text-(--b-heading) text-base overflow-hidden">
            <p class="mb-1">{{ $item['extra_text'] }}</p>
            <div class="w-full transform -translate-x-0 group-hover:translate-x-full h-0.5 bg-gradient-cyan transition ease-in-out duration-500"></div></span></div>
      @endforeach
      </div>
  </div>
</div>
