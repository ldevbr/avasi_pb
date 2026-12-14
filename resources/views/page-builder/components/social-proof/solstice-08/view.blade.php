<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center justify-center -mx-4">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full xl:w-1/6 p-4">
        <p class="pb-lead text-(--b-text) text-center">{{ $data['subtitle'] }}</p>
      </div>
      @endif
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 xl:w-1/6 p-4">
        <div class="pb-card py-4 px-3 bg-(--b-background)">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
