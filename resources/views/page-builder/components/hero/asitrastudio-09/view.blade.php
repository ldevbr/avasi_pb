<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-5/12 px-4 mb-6 lg:mb-0">
        <div class="flex flex-col h-full">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'block w-full mb-6 aspect-[4/3] max-h-[40rem]'])
          @endif
          <div class="pb-card py-10 px-10 h-full bg-(--b-background)">
            <h1 class="pb-display max-w-xs md:max-w-md mb-4 text-(--b-heading)">{{ $data['title'] }}</h1>
            <div class="max-w-sm ml-auto text-right">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <span class="pb-lead block mb-1">{{ $data['subtitle'] }}</span>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <span class="text-sm block mb-3">{{ $data['extra_text'] }}</span>
              @endif
              <p>
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <span class="block">{{ $data['extra_text_2'] }}</span>
                @endif
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <span class="block">{{ $data['extra_text_3'] }}</span>
                @endif
                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                <span class="block">{{ $data['extra_text_4'] }}</span>
                @endif
              </p>
            </div>
          </div>
        </div>
      </div>
      <div class="w-full lg:w-7/12 px-4">
        <div class="relative h-full">
          @if ($elements['image_2'])
          <div class="absolute top-0 right-0 m-6 w-44 h-44 flex items-center justify-center">
            @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'relative w-full aspect-[4/3] max-h-[40rem]'])
          </div>
          @endif
          @if ($elements['image_3'])
          @include('page-builder.partials.image', ['image' => $data['image_3'], 'role' => 'photo', 'frame' => 'block h-full w-full pb-media'])
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
