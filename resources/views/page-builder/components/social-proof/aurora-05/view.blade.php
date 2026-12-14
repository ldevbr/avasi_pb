<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="text-center mb-10">
      <h2 class="pb-title text-(--b-text)">{{ $data['title'] }} <span class="text-(--b-heading)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h2>
    </div>
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-10">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
      </div>
      @endforeach
      </div>
  </div>
</div>
