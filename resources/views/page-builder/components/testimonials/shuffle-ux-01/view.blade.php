<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4">
      @if ($elements['image'])
      <div class="w-full lg:w-5/12 px-4 mb-12 lg:mb-0">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto object-cover rounded-lg w-full', 'placeholderClass' => 'mx-auto object-cover rounded-lg w-full aspect-[4/3]'])
      </div>
      @endif
      <div class="w-full lg:w-7/12 px-4">
        <div class="max-w-xl lg:ml-auto">
          @if ($elements['image_2'])
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'mb-4 w-full', 'placeholderClass' => 'mb-4 w-full aspect-[4/3]'])
          @endif
          <h2 class="mb-4 text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          @foreach ($data['testimonials'] as $item)
          <p class="mb-9 text-lg text-(--b-text) leading-loose">{{ $item['quote'] }}</p>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
