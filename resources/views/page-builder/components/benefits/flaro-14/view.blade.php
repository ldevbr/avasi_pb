<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="mb-20 flex flex-wrap items-end -m-8">
      <div class="w-full md:w-1/2 p-8">
        <h2 class="pb-title md:max-w-xl text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full md:w-1/2 p-8">
        <p class="pb-lead text-(--b-heading) md:max-w-lg">{{ $data['subtitle'] }}</p>
      </div>
      @endif
    </div>
    @if ($elements['images'] && filled($data['images']))
    <div class="flex flex-wrap -m-3">
      @foreach ($data['images'] as $item)
      <div class="w-full md:w-1/3 p-3">
        <span class="flex justify-center md:block h-full">
          <div class="relative h-full rounded-3xl overflow-hidden">
            @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-full md:w-full transform hover:scale-105 transition ease-in-out duration-1000 w-full'])
          </div>
        </span>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
