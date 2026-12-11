<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap lg:items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-xl">
          <h2 class="font-heading mb-6 text-6xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-20 tracking-tight">{{ $data['subtitle'] }}</p>
          @endif
          <div class="flex flex-wrap -m-6">
            @foreach ($data['benefits'] as $item)
            <div class="w-full md:w-1/2 p-6">
              <h3 class="mb-2 text-xl font-semibold tracking-tight text-(--b-heading)">{{ $item['title'] }}</h3>
              <p class="tracking-tight">{{ $item['text'] }}</p>
            </div>
            @endforeach
            </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        <div class="mx-auto">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'transform hover:-translate-y-2 transition duration-500 w-full', 'placeholderClass' => 'transform hover:-translate-y-2 transition duration-500 w-full aspect-[4/3]'])
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
