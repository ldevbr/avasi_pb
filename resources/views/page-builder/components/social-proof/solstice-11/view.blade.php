<div class="overflow-hidden relative overflow-x-clip">
  @if ($elements['subtitle'] && filled($data['subtitle']))
  <p class="pb-lead text-center text-(--b-heading) mb-10">{{ $data['subtitle'] }}</p>
  @endif
  @foreach ($data['logos'] as $item)
  <div class="h-28 mb-4 transform -translate-x-24">
    <div class="absolute left-1/2 transform -translate-x-1/2 flex gap-4">
      <div class="pb-card w-80 h-28 bg-(--b-heading)/10 py-8 px-10 flex items-center justify-center">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
      </div>
      <div class="pb-card w-80 h-28 bg-(--b-heading)/10 py-8 px-10 flex items-center justify-center">
        @include('page-builder.partials.image', ['image' => $item['logo_2'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
      </div>
      <div class="pb-card w-80 h-28 bg-(--b-heading)/10 py-8 px-10 flex items-center justify-center">
        @include('page-builder.partials.image', ['image' => $item['logo_3'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
      </div>
      <div class="pb-card w-80 h-28 bg-(--b-heading)/10 py-8 px-10 flex items-center justify-center">
        @include('page-builder.partials.image', ['image' => $item['logo_4'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
      </div>
      <div class="pb-card w-80 h-28 bg-(--b-heading)/10 py-8 px-10 flex items-center justify-center">
        @include('page-builder.partials.image', ['image' => $item['logo_5'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
      </div>
    </div>
  </div>
  @endforeach
  </div>
