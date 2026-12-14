<div class="border border-(--b-text)/20 overflow-x-clip">
  <div class="pb-container">
    <div class="rounded-3xl">
      <div class="py-16 px-8 md:max-w-3xl mx-auto text-center">
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mb-6 mx-auto rounded-full w-full aspect-[4/3] max-h-[40rem]'])
        @endif
        @foreach ($data['testimonials'] as $item)
        <p class="pb-quote mb-10">{{ $item['quote'] }}</p>
        @endforeach
        <h3 class="pb-title mb-2 text-(--b-heading)">{{ $data['title'] }}</h3>
        </div>
    </div>
  </div>
</div>
