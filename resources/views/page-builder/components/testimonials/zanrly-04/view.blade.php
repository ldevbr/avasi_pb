<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="px-8 border border-(--b-text)/20 rounded-3xl">
      <div class="max-w-7xl mx-auto">
        <div class="flex flex-wrap lg:items-center -m-8">
          @if ($elements['image'])
          <div class="w-full md:w-1/2 p-8">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto md:ml-0 rounded-3xl w-full', 'placeholderClass' => 'mx-auto md:ml-0 rounded-3xl w-full aspect-[4/3]'])
          </div>
          @endif
          <div class="w-full md:w-1/2 p-8">
            @foreach ($data['testimonials'] as $item)
            <p class="mb-10 text-2xl font-bold">{{ $item['quote'] }}</p>
            @endforeach
            <h3 class="font-heading text-2xl text-(--b-heading) font-black">{{ $data['title'] }}</h3>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
