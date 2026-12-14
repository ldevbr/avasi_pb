<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative z-10">
    <div class="flex flex-wrap items-center justify-between -m-6">
      <div class="w-full md:w-1/2 p-6">
        <div class="md:max-w-xl">
          <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
        </div>
      </div>
      @if ($elements['logos'] && filled($data['logos']))
      <div class="w-full md:w-1/2 p-6">
        <div class="flex flex-wrap md:justify-end -m-2">
          @foreach ($data['logos'] as $item)
          <div class="w-auto p-2"><span>@include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])</span></div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
