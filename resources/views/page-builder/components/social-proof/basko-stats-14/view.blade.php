<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap lg:items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="max-w-md">
          <h2 class="font-heading mb-6 text-6xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-8 text-xl">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-5 py-4 font-semibold tracking-tight'])
        </div>
      </div>
      @if ($elements['stats'] && filled($data['stats']))
      <div class="w-full md:w-1/2 p-8">
        <div class="max-w-md mx-auto md:mr-0">
          <div class="flex flex-wrap -m-10">
            @foreach ($data['stats'] as $item)
            <div class="w-full lg:w-1/2 p-10">
              <h3 class="font-heading mb-2 inline-block text-6xl md:text-7xl tracking-tighter text-(--b-heading)">{{ $item['value'] }}</h3>
              <p class="font-medium tracking-tight">{{ $item['label'] }}</p>
            </div>
            @endforeach
            </div>
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
