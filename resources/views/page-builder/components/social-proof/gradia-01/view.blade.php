<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead mb-16 text-(--b-heading) text-center">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap justify-center -m-10">
      @foreach ($data['logos'] as $item)
      <div class="w-auto p-10">@include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])</div>
      @endforeach
      </div>
  </div>
</div>
