<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="pb-card px-8 border border-(--b-text)/20">
      <div class="pb-container">
        <div class="flex flex-wrap lg:items-center -m-8">
          @if ($elements['image'])
          <div class="w-full md:w-1/2 p-8">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto md:ml-0 pb-media w-full aspect-[4/3] max-h-[40rem]'])
          </div>
          @endif
          <div class="w-full md:w-1/2 p-8">
            @foreach ($data['testimonials'] as $item)
            <p class="pb-quote mb-10">{{ $item['quote'] }}</p>
            @endforeach
            <h3 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h3>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
