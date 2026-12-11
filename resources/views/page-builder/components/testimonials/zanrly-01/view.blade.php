<div class="border border-(--b-text)/20 ooverflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="rounded-3xl">
      <div class="py-16 px-8 md:max-w-3xl mx-auto text-center">
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mb-6 mx-auto rounded-full w-full', 'placeholderClass' => 'mb-6 mx-auto rounded-full w-full aspect-[4/3]'])
        @endif
        @foreach ($data['testimonials'] as $item)
        <p class="mb-10 text-2xl font-bold">{{ $item['quote'] }}</p>
        @endforeach
        <h3 class="font-heading mb-2 text-2xl text-(--b-heading) font-black">{{ $data['title'] }}</h3>
        </div>
    </div>
  </div>
</div>
