<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="pb-card px-4 border border-(--b-text)/20">
      <div class="flex flex-wrap items-center py-11 -m-8">
        @foreach ($data['logos'] as $item)
        <div class="w-full sm:w-1/3 lg:w-1/6 p-8">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
