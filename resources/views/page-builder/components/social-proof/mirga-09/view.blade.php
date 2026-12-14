<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead mb-14 text-center">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex items-center justify-center gap-28 absolute left-0 right-0">
      @foreach ($data['logos'] as $item)
      @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-9 mx-auto mix-blend-multiply w-32'])
      @endforeach
      </div>
  </div>
</div>
