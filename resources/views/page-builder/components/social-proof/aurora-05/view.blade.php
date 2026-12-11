<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="text-center mb-10">
      <h5 class="text-(--b-text) text-lg">{{ $data['title'] }} <span class="text-(--b-background)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h5>
    </div>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-10">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
      </div>
      @endforeach
      </div>
  </div>
</div>
