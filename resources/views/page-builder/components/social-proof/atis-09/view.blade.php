<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center">
      <div class="mb-12 lg:mb-0 w-full lg:w-1/2">
        <div class="max-w-md">
          <h2 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/2 flex flex-wrap -mx-2">
        @foreach ($data['logos'] as $item)
        <div class="mb-4 w-full lg:w-1/3 px-2">
          <div class="pb-card py-16 bg-(--b-surface)">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-6 w-32'])
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
