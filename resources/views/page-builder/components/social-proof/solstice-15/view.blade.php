<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center justify-between -mx-4">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full lg:w-1/3 p-4">
        <p class="pb-lead text-(--b-accent)">{{ $data['subtitle'] }}</p>
      </div>
      @endif
      <div class="w-full lg:w-2/3 p-4">
        <div class="flex flex-wrap items-center -mx-4">
          @foreach ($data['logos'] as $item)
          <div class="w-full md:w-1/2 xl:w-1/4 p-4">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
