<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="max-w-3xl mx-auto text-center mb-16">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h1 class="pb-title mt-4 mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-4 items-center">
      @if ($elements['stats'] && filled($data['stats']))
      <div class="w-full xl:w-1/2 px-4 mb-14 xl:mb-0">
        <div class="flex flex-wrap -mx-2 -mb-8">
          @foreach ($data['stats'] as $item)
          <div class="w-full md:w-1/2 px-4 mb-8">
            <div class="pb-card flex flex-col items-center justify-center p-6 bg-(--b-background) border-3 border-(--b-accent) shadow-md text-center">
              <div>
                <h3 class="pb-stat mb-3 text-(--b-heading)">{{ $item['value'] }}</h3>
                <h4 class="mb-4 text-(--b-heading)">{{ $item['label'] }}</h4>
                <p class="text-(--b-accent)">{{ $item['extra_text'] }}</p>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @endif
      @if ($elements['image'])
      <div class="w-full xl:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block w-full h-128 border-3 border-(--b-accent) shadow-md pb-media'])
      </div>
      @endif
    </div>
  </div>
</div>
