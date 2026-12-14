<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead mb-10 text-(--b-text) text-center">{{ $data['subtitle'] }}</p>
    @endif
    <div class="pb-container">
      <div class="flex flex-wrap items-center justify-center -m-6">
        @foreach ($data['logos'] as $item)
        <div class="w-auto p-6">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
