<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <h2 class="mb-5 max-w-2xl mx-auto font-heading font-bold text-center text-6xl sm:text-7xl text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="mb-16 text-base max-w-md mx-auto text-center text-(--b-text)">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap -m-5">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/3 p-5">
        <div class="h-full p-0.5 bg-gradient-cyan transform hover:-translate-y-3 rounded-10 transition ease-out duration-1000">
          <div class="h-full px-7 py-8 bg-(--b-background) rounded-lg">@include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'mb-8', 'placeholderClass' => 'mb-8 size-10 rounded-full'])
            <p class="mb-8 text-lg text-(--b-heading)">{{ $item['quote'] }}</p>
            <h3 class="mb-1.5 font-heading font-bold text-lg text-(--b-heading)">{{ $item['name'] }}</h3>
            <p class="text-sm text-(--b-text)">{{ $item['role'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
