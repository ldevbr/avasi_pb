<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-10">
        <div class="max-w-md">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow inline-block py-px px-2 mb-4 text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
          @endif
          <h3 class="pb-title mb-8 text-(--b-heading)">{{ $data['title'] }}</h3>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4">
        <div class="flex flex-wrap justify-center -mx-4">
          @foreach ($data['logos'] as $item)
          <div class="w-full md:w-1/2 px-4 mb-8">
            <div class="pb-card flex items-center h-32 md:h-36 px-4 md:px-8 bg-(--b-surface) shadow-md">
              @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
