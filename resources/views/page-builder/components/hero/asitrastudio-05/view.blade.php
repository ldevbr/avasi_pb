<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="xl:max-w-5xl mt-8">
      <h1 class="pb-display z-10 relative mb-9 lg:mb-14 text-(--b-heading)">{{ $data['title'] }}</h1>
      <div class="lg:hidden relative ml-auto max-w-2xl sm:pb-10">
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full max-w-lg ml-auto sm:-mt-20 mb-10 aspect-[4/3] max-h-[40rem]'])
        @endif
        <div class="hidden sm:block absolute bottom-0 left-0 md:ml-12 mb-10 max-w-sm text-right">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <span class="pb-lead block">{{ $data['subtitle'] }}</span>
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
      <div class="relative inline-flex flex-wrap md:flex-nowrap items-end">
        <div class="relative inline-block order-last lg:order-first md:mr-4 2xl:mr-24">
          @if ($elements['image_2'])
          @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'block w-full h-80 md:max-w-sm xl:max-w-xl'])
          @endif
          @if ($elements['image_3'])
          <div class="absolute top-0 right-0 w-40 h-40 mt-5 sm:-mr-20 flex items-center justify-center">
            @include('page-builder.partials.image', ['image' => $data['image_3'], 'role' => 'photo', 'frame' => 'relative w-full aspect-[4/3] max-h-[40rem]'])
          </div>
          @endif
        </div>
        <div class="sm:hidden lg:block relative z-10 ml-auto max-w-sm mb-10 2xl:mb-0 lg:mr-10 2xl:mr-4 text-right">
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <span class="text-sm block mb-1">{{ $data['extra_text_5'] }}</span>
          @endif
          @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
          <span class="text-sm block mb-3">{{ $data['extra_text_6'] }}</span>
          @endif
          <p>
            @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
            <span class="block">{{ $data['extra_text_7'] }}</span>
            @endif
            @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
            <span class="block">{{ $data['extra_text_8'] }}</span>
            @endif
            @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
            <span class="block">{{ $data['extra_text_9'] }}</span>
            @endif
          </p>
        </div>
      </div>
    </div>
    @if ($elements['image_4'])
    <div class="hidden lg:block absolute top-0 right-0 w-1/2 -mt-6">
      @include('page-builder.partials.image', ['image' => $data['image_4'], 'role' => 'photo', 'frame' => 'block w-full aspect-[4/3] max-h-[40rem]'])
    </div>
    @endif
  </div>
</div>
