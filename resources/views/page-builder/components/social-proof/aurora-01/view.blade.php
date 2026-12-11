<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="text-center mb-10">
      <h5 class="text-(--b-heading) text-sm">{{ $data['title'] }}</h5>
    </div>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 lg:w-1/4 px-4 mb-10">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block mx-auto md:mx-0', 'placeholderClass' => 'block mx-auto md:mx-0 h-8 w-28'])
      </div>
      @endforeach
      </div>
  </div>
</div>
