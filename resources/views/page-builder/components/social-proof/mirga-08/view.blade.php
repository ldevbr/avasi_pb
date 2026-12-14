<div class="overflow-x-clip">
  <div class="pb-container">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead mb-14 text-center">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap items-center justify-center -m-8 mb-8">
      @foreach ($data['logos'] as $item)
      <div class="w-auto p-8">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-9 mix-blend-multiply w-32'])
      </div>
      @endforeach
      </div>
    <div class="flex flex-wrap items-center justify-center -m-8">
      @foreach ($data['logos_2'] as $item)
      <div class="w-auto p-8">
        @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'h-9 mix-blend-multiply w-full'])
      </div>
      @endforeach
      </div>
  </div>
</div>
