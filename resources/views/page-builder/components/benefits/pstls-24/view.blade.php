<div class="relative overflow-x-clip">
  <div class="pb-container relative">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full lg:w-1/2 px-4 mb-10 lg:mb-0">
        <div class="flex flex-wrap -mx-4">
          <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0 md:mt-14 lg:mt-20">
            @if ($elements['image'])
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full h-96 mb-8'])
            @endif
            <div class="w-full h-96 bg-(--b-background)"></div>
          </div>
          <div class="w-full md:w-1/2 px-4">
            <div class="hidden md:block w-full h-96 bg-(--b-background) mb-8"></div>
            @if ($elements['image_2'])
            @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'w-full h-96'])
            @endif
          </div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4">
        <div class="max-w-md lg:mx-auto">
          <h2 class="pb-title mb-9 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead mb-14 text-(--b-heading)">{{ $data['subtitle'] }}</p>
          @endif
          <div>
            @foreach ($data['benefits'] as $item)
            <div class="flex items-center mb-8">
              <p class="pb-heading text-(--b-heading)">{{ $item['title'] }}</p>
            </div>
            @endforeach
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
