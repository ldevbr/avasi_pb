<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-5/12 px-4 mb-6 lg:mb-0">
        <div class="flex flex-col h-full">
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full mb-6', 'placeholderClass' => 'block w-full mb-6 aspect-[4/3]'])
          @endif
          <div class="py-10 px-10 h-full bg-(--b-background) rounded-4xl">
            <h1 class="max-w-xs md:max-w-md font-heading text-5xl sm:text-7xl mb-4 tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h1>
            <div class="max-w-sm ml-auto text-right">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <span class="block mb-1 text-xs">{{ $data['subtitle'] }}</span>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <span class="block mb-3 text-xs">{{ $data['extra_text'] }}</span>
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
            @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'relative w-full', 'placeholderClass' => 'relative w-full aspect-[4/3]'])
          </div>
          @endif
          @if ($elements['image_3'])
          @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'block h-full w-full rounded-4xl object-cover', 'placeholderClass' => 'block h-full w-full rounded-4xl object-cover'])
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
