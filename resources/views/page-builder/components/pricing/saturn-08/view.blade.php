<div class="relative overflow-hidden overflow-x-clip">
  <div class="pt-32 pb-52 bg-(--b-accent)/10">
    <div class="pb-container">
      <div class="pb-container max-w-2xl mb-24 text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow inline-block py-1 px-3 mb-4 bg-(--b-accent) text-(--b-button-text) rounded-full">{{ $data['badge'] }}</span>
        @endif
        <h1 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
    </div>
  </div>
  <div class="pb-container">
    <div class="max-w-md lg:max-w-4xl mx-auto">
      <div class="pb-card -mt-52 mb-16 lg:mb-8 py-9 px-8 sm:px-14 bg-(--b-background) shadow-xl">
        <div class="flex flex-wrap -mx-4 items-center">
          <div class="w-full lg:w-2/5 mb-8 lg:mb-0 px-4 pb-12 lg:py-4 border-b lg:border-0 lg:border-r border-(--b-text)/20">
            <div class="text-center">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <span class="block mb-4">{{ $data['extra_text'] }}</span>
              @endif
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <span class="block text-(--b-heading) mb-5">{{ $data['extra_text_2'] }}</span>
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn relative group overflow-hidden'])
            </div>
          </div>
          <div class="w-full lg:w-3/5 px-4 py-2">
            <div class="max-w-sm ml-auto">
              @if ($elements['note'] && filled($data['note']))
              <p class="text-(--b-text) mb-8">{{ $data['note'] }}</p>
              @endif
              @if ($elements['items'] && filled($data['items']))
              <ul>
                @foreach ($data['items'] as $item)
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                  <span class="text-sm ml-2 text-(--b-heading)">{{ $item['text'] }}</span>
                </li>
                @endforeach
                </ul>
              @endif
            </div>
          </div>
        </div>
      </div>
      @if ($elements['items_2'] && filled($data['items_2']))
      <div class="lg:flex items-center justify-center">
        @foreach ($data['items_2'] as $item)
        <div class="flex mb-12 lg:mb-0 sm:mr-24 items-center max-w-xs overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
          <div class="flex shrink-0 w-12 h-12 mr-4 items-center justify-center rounded-full bg-(--b-surface) snap-start">
            @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
          </div>
          <p class="text-(--b-heading) snap-start">{{ $item['text'] }}</p>
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
