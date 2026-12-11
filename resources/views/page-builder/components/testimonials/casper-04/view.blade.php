<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4">
    <div class="max-w-xl lg:max-w-none mx-auto">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="relative w-full lg:w-1/2 px-4 mb-20 lg:mb-0">
          <div class="relative max-w-md xl:max-w-xl mx-auto lg:mx-0 overflow-hidden">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="inline-flex items-center px-3.5 h-7 mb-9 text-xs font-medium text-(--b-heading) leading-6 bg-gradient-tag rounded-full">{{ $data['badge'] }}</span>
            @endif
            <div class="mb-8 whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
              <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                <p class="text-3xl text-(--b-heading) font-medium leading-tight mb-8">{{ $data['title'] }}</p>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <span class="block text-2xl text-(--b-heading) font-medium">{{ $data['subtitle'] }}</span>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <span class="text-lg text-(--b-text)">{{ $data['extra_text'] }}</span>
                @endif
              </div>
              <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <p class="text-3xl text-(--b-heading) font-medium leading-tight mb-8">{{ $data['extra_text_2'] }}</p>
                @endif
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <span class="block text-2xl text-(--b-heading) font-medium">{{ $data['extra_text_3'] }}</span>
                @endif
                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                <span class="text-lg text-(--b-text)">{{ $data['extra_text_4'] }}</span>
                @endif
              </div>
              <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                <p class="text-3xl text-(--b-heading) font-medium leading-tight mb-8">{{ $data['extra_text_5'] }}</p>
                @endif
                @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                <span class="block text-2xl text-(--b-heading) font-medium">{{ $data['extra_text_6'] }}</span>
                @endif
                @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                <span class="text-lg text-(--b-text)">{{ $data['extra_text_7'] }}</span>
                @endif
              </div>
            </div>
            <div>
            </div>
          </div>
        </div>
        @if ($elements['image'])
        <div class="w-full lg:w-1/2 px-4">
          <div class="relative flex items-center justify-center max-w-md xl:max-w-lg mx-auto lg:mx-0 lg:mr-0 px-16 h-112 lg:h-128 rounded-3xl overflow-hidden">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'relative z-10 block w-full', 'placeholderClass' => 'relative z-10 block w-full aspect-[4/3]'])
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
