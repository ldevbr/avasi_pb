<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-container">
      <div class="max-w-2xl mx-auto mb-20 text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow inline-flex items-center h-6 mb-6 px-2 text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['badge'] }}</span>
        @endif
        <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
      </div>
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['testimonials'] as $item)
        <div class="w-full lg:w-1/3 px-4 mb-10 lg:mb-0">
          <div class="pb-card flex flex-col max-w-sm mx-auto lg:max-w-none items-start h-full p-8 bg-(--b-heading)/10 border border-(--b-background)/20">
            @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'block h-8 mb-8 aspect-square w-auto'])
            <div class="pr-4">
              <p class="pb-quote text-(--b-heading) mb-20">{{ $item['quote'] }}</p>
              <div class="flex items-center mt-auto">
                @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'role' => 'avatar', 'frame' => 'block h-12 w-12 rounded-full'])
                <div class="pl-4">
                  <span class="pb-heading block text-(--b-heading)">{{ $item['name'] }}</span>
                  <span class="text-sm text-(--b-heading)/70">{{ $item['role'] }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
