<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4 mb-12">
    <div class="flex flex-wrap -m-6">
      <div class="w-full p-6">
        <h2 class="mb-16 max-w-xl mx-auto font-heading font-bold text-center text-6xl sm:text-7xl text-(--b-heading)">{{ $data['title'] }}</h2>
        <div class="flex flex-wrap -m-6">
          <div class="w-full lg:w-1/2 p-6">
            @foreach ($data['benefits'] as $item)
            <div class="mb-11 lg:max-w-sm">
              <h3 class="mb-4 text-transparent bg-clip-text bg-gradient-purple2 font-heading text-xl text-(--b-heading)">{{ $item['title'] }}</h3>
              <p class="text-(--b-text) text-base">{{ $item['text'] }}</p>
            </div>
            @endforeach
            </div>
        </div>
      </div>
    </div>
  </div>
  @if ($elements['image'])
  <div class="ml-auto lg:absolute lg:top-64 lg:right-0 lg:w-1/2 overflow-hidden bg-gradient-purple2 rounded-tl-3xl rounded-bl-3xl">@include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'relative left-16 top-16 transform hover:-translate-x-5 hover:-translate-y-5 transition ease-in-out duration-500 w-full', 'placeholderClass' => 'relative left-16 top-16 transform hover:-translate-x-5 hover:-translate-y-5 transition ease-in-out duration-500 w-full aspect-[4/3]'])</div>
  @endif
</div>
