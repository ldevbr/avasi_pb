<div class="overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-8 text-(--b-text)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -mx-4 -mb-6">
      @foreach ($data['logos'] as $item)
      <div class="w-full sm:w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-6">
        <div class="pb-card py-10 px-2 border border-(--b-accent)">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-6 w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
