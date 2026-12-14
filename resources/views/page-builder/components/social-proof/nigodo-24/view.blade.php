<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full lg:w-1/2 px-4 mb-14 lg:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h1 class="pb-title mt-2 mb-10 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="w-full lg:w-1/2 px-4">
        <div class="flex flex-wrap -mx-4">
          @foreach ($data['logos'] as $item)
          <div class="w-full md:w-1/2 px-4 mb-8">
            <div class="pb-card flex items-center justify-center h-44 p-6 md:px-12 bg-(--b-background) border-3 border-(--b-accent) shadow-md">
              @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
