<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
        <div class="max-w-md">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow">{{ $data['badge'] }}</span>
          @endif
          <h2 class="pb-title mt-2 mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4">
        <div class="flex flex-wrap -mx-4 -mb-8">
          @foreach ($data['logos'] as $item)
          <div class="w-1/2 sm:w-1/3 px-4 mb-8">
            <div class="pb-card flex h-32 px-4 items-center justify-center bg-(--b-background)">
              @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block h-10 w-32'])
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
