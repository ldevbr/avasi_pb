<div class="overflow-x-clip">
  <div class="font-medium">
    <div class="container px-4 mx-auto">
      <h2 class="font-heading text-9xl md:text-9xl xl:text-9xl leading-tight mb-12 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-lg leading-6 font-normal text-(--b-text) mb-20 text-center">{{ $data['subtitle'] }}</p>
      @endif
      <div class="md:grid md:grid-cols-2 md:gap-x-16 gap-8 max-w-6xl mx-auto">
        @foreach ($data['plans'] as $item)
        <div class="p-8 md:p-14 mb-8 md:mb-0 shadow-2xl rounded-4xl bg-(--b-background)">
          <div class="flex flex-wrap items-center justify-between -mb-4">
            <h3 class="mb-4 font-heading text-7xl leading-10 tracking-tight text-(--b-heading)">{{ $item['name'] }}</h3>
            <div class="mb-4 font-heading pl-4 text-3xl flex items-center leading-5 tracking-tighter">{{ $item['price'] }}</div>
          </div>
          <p class="font-normal font-heading text-base leading-loose text-(--b-text) mt-6 mb-10">{{ $item['text'] }}</p>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn block py-3 px-10 md:mr-auto w-full md:max-w-max text-xl leading-7 font-medium tracking-tighter font-heading text-center'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
