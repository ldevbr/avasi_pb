<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-14 max-w-xl mx-auto text-center">
      <h2 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -m-8">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/3 p-8">
        <div class="w-64 mx-auto text-center">
          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'mx-auto mb-7 w-full aspect-[4/3] max-h-[40rem]'])
          <p class="pb-heading">{{ $item['title'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
