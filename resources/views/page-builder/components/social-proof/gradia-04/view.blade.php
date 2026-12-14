<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -m-6">
      <div class="w-full md:w-1/2 p-6">
        <div class="max-w-sm">
          @if ($elements['badge'] && filled($data['badge']))
          <p class="pb-eyebrow mb-5 inline-block text-transparent bg-clip-text">{{ $data['badge'] }}</p>
          @endif
          <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
        </div>
      </div>
      <div class="w-full md:w-1/2 p-6">
        <div class="flex flex-wrap justify-center md:justify-start -m-5">
          @foreach ($data['logos'] as $item)
          <div class="w-auto p-5">@include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])</div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
