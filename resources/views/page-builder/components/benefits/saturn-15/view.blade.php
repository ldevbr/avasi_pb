<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="pb-container">
      <div class="flex flex-wrap items-center -mx-4 mb-24">
        @if ($elements['image'])
        <div class="w-full lg:w-1/2 px-4 order-last lg:order-first">
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block max-w-lg mx-auto lg:mx-0 w-full aspect-[4/3] max-h-[40rem]'])
        </div>
        @endif
        <div class="w-full lg:w-1/2 px-4 mb-24 lg:mb-0">
          <div class="max-w-lg mx-auto lg:mr-0">
            <h1 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
            @foreach ($data['benefits'] as $item)
            <p class="pb-heading max-w-md text-(--b-text) mb-20">{{ $item['title'] }}</p>
            @endforeach
            <div class="flex items-center">
              @if ($elements['image_2'])
              @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
              @endif
              <div class="ml-4">
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <span class="pb-lead">{{ $data['subtitle'] }}</span>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <span class="text-sm block text-(--b-text)">{{ $data['extra_text'] }}</span>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
