<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative z-10">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead mb-14 text-(--b-text) text-center uppercase">{{ $data['subtitle'] }}</p>
    @endif
    <div class="pb-container flex flex-wrap -m-3">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 p-3">
        <div class="pb-card flex items-center justify-center py-8 px-9 h-full bg-(--b-background)">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
