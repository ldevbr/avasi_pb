<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container">
      <div class="max-w-2xl mx-auto mb-14 text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow inline-block mb-4 text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="pb-title text-(--b-heading) mb-8">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="flex flex-wrap items-center -mx-4 -mb-8">
        @foreach ($data['logos'] as $item)
        <div class="w-full sm:w-1/2 lg:w-1/3 xl:w-1/6 px-4 mb-8">
          <div class="pb-card flex items-center justify-center px-6 h-36 bg-(--b-heading) border-2 border-(--b-text)/20 shadow-sm text-(--b-background)">
            @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
