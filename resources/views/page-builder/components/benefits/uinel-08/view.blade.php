<div class="font-medium rounded-b-full overflow-x-clip">
  <div class="container px-4 mx-auto">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="uppercase tracking-widest text-xs leading-4 mb-9 block text-center text-(--b-text)">{{ $data['badge'] }}</span>
    @endif
    <h2 class="font-heading text-9xl md:text-9xl xl:text-9xl leading-tight mb-28 2xl:mb-24 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="mb-24 grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-16 bg-(--b-background) rounded-3xl py-20 px-8 md:px-16 xl:px-24">
      @foreach ($data['benefits'] as $item)
      <div class="text-center md:text-left">
        <h3 class="mb-2 font-heading text-3xl leading-loose text-(--b-heading)">{{ $item['title'] }}</h3>
        <p class="font-normal leading-loose text-(--b-text)">{{ $item['text'] }}</p>
      </div>
      @endforeach
      </div>
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block py-5 px-10 mx-auto text-xl leading-6 font-medium tracking-tighter font-heading'])
  </div>
</div>
