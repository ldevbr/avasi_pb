<div class="relative overflow-x-clip">
  <div class="relative z-10">
    <div class="pb-container">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead mb-20 text-center text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      <div class="flex flex-wrap -mx-4 items-center">
        @foreach ($data['logos'] as $item)
        <div class="w-full md:w-1/2 lg:w-1/4 px-4 text-center mb-14 lg:mb-0">@include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])</div>
        @endforeach
        </div>
    </div>
  </div>
</div>
