<div class="overflow-x-clip">
  <div class="container mx-auto px-4 text-center">
    <h3 class="mb-10 text-2xl font-heading text-(--b-heading)">{{ $data['title'] }}</h3>
    <div class="flex flex-wrap -mx-2">
      @foreach ($data['logos'] as $item)
      <div class="mb-4 w-full md:w-1/2 lg:w-1/4 px-2">
        <div class="py-16 bg-(--b-surface) rounded-sm">
          <span>
            @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto h-8', 'placeholderClass' => 'mx-auto h-8 w-28'])
          </span>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
