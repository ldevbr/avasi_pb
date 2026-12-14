<div class="overflow-x-clip">
  <div class="pb-container">
    <h3 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h3>
    <div class="flex flex-wrap -mx-4 -mb-8">
      @foreach ($data['logos'] as $item)
      <div class="w-full sm:w-1/2 md:w-1/3 xl:w-1/6 px-4 mb-8">
        <div class="flex h-32 px-4 items-center justify-center border-r border-transparent md:border-(--b-text)/20">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block h-10 w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
