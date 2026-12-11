<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-6xl mx-auto">
      <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-4 justify-items-center items-center">
        @foreach ($data['logos'] as $item)
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mb-10 lg:mb-0 h-10', 'placeholderClass' => 'mb-10 lg:mb-0 h-10 h-8 w-28'])
        @endforeach
        </div>
    </div>
  </div>
</div>
