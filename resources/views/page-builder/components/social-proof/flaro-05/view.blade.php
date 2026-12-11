<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap justify-center">
      @foreach ($data['logos'] as $item)
      <div class="w-auto">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
      </div>
      @endforeach
      </div>
    <h2 class="mb-6 text-6xl md:text-8xl xl:text-9xl text-center font-bold font-heading tracking-px-n leading-none md:max-w-2xl mx-auto text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="text-lg text-(--b-text) text-center font-medium leading-normal md:max-w-lg mx-auto">{{ $data['subtitle'] }}</p>
    @endif
  </div>
</div>
