<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="w-full lg:w-1/2 px-4 mb-16">
          <div class="max-w-lg">
            <h2 class="pb-title max-w-xs mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4">
          <div class="flex flex-wrap items-center -mx-4 -mb-8">
            @foreach ($data['logos'] as $item)
            <div class="w-full sm:w-1/2 md:w-1/3 px-4 mb-8">
              <div class="pb-card flex items-center justify-center px-6 h-36 bg-(--b-background) border-2 border-(--b-text)/20 shadow-sm">
                @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-10 w-32'])
              </div>
            </div>
            @endforeach
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
