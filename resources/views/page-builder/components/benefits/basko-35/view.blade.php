<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-24 max-w-xl">
      <h2 class="font-heading mb-8 text-6xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h2>
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex items-center px-5 py-4 font-semibold tracking-tight'])
    </div>
    <div class="flex flex-wrap -m-8">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 p-8">
        <div class="md:max-w-xs">
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'mb-6 w-full', 'placeholderClass' => 'mb-6 w-full aspect-[4/3]'])
          <h3 class="mb-4 text-xl font-semibold tracking-tight text-(--b-heading)">{{ $item['title'] }}</h3>
          <p class="tracking-tight">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
