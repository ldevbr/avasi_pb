<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="pb-container max-w-2xl mb-24 text-center">
      <h1 class="pb-title text-(--b-heading) mb-8">{{ $data['title'] }}</h1>
      <div class="flex items-center justify-center">
        <div class="relative inline-flex p-1 w-12 h-7 items-center justify-end bg-(--b-surface) rounded-full">
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span class="pb-lead ml-3 text-(--b-heading)">{{ $data['subtitle'] }}</span>
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <span class="ml-3 text-(--b-heading)">{{ $data['extra_text'] }}</span>
        @endif
      </div>
    </div>
    <div class="pb-container">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/3 px-4 lg:pt-16 mb-8 lg:mb-0">
          <div class="pb-card max-w-sm mx-auto p-10 bg-(--b-surface) border border-(--b-text)/20">
            @if ($elements['image'])
            <div class="flex mb-4 items-center justify-center w-10 h-10 bg-(--b-surface) rounded-full">
              @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
            </div>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="block text-(--b-heading) mb-2">{{ $data['extra_text_2'] }}</span>
            @endif
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <p class="text-(--b-text) mb-6">{{ $data['extra_text_3'] }}</p>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <span class="flex items-end">{{ $data['extra_text_4'] }}</span>
            @endif
            <div class="mt-6">
              @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
              <span class="block mb-4">{{ $data['extra_text_5'] }}</span>
              @endif
              <ul class="mb-10">
                @if ($elements['items'] && filled($data['items']))
                @foreach ($data['items'] as $item)
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                  <span class="text-sm ml-2 text-(--b-heading)">{{ $item['text'] }}</span>
                </li>
                @endforeach
                @endif
                @if ($elements['items_2'] && filled($data['items_2']))
                @foreach ($data['items_2'] as $item)
                <li class="flex mb-6 items-center">
                  <span class="text-sm ml-2 text-(--b-text) line-through">{{ $item['text'] }}</span>
                </li>
                @endforeach
                @endif
                </ul>
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary relative group overflow-hidden'])
            </div>
          </div>
        </div>
        <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
          <div class="pb-card max-w-sm mx-auto p-10 bg-(--b-heading) text-(--b-background)">
            @if ($elements['image_2'])
            <div class="flex mb-4 items-center justify-center w-10 h-10 bg-(--b-accent) rounded-full">
              @include('page-builder.partials.image', ['image' => $data['image_2'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
            </div>
            @endif
            @if ($elements['note'] && filled($data['note']))
            <span class="block text-(--b-background) mb-2">{{ $data['note'] }}</span>
            @endif
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <p class="text-(--b-background)/70 mb-6">{{ $data['extra_text_6'] }}</p>
            @endif
            @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
            <span class="flex items-end">{{ $data['extra_text_7'] }}</span>
            @endif
            <div class="mt-6">
              @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
              <span class="block text-(--b-background) mb-4">{{ $data['extra_text_8'] }}</span>
              @endif
              <ul class="mb-10">
                @if ($elements['items_3'] && filled($data['items_3']))
                @foreach ($data['items_3'] as $item)
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                  <span class="text-sm ml-2 text-(--b-background)">{{ $item['text'] }}</span>
                </li>
                @endforeach
                @endif
                @if ($elements['items_4'] && filled($data['items_4']))
                @foreach ($data['items_4'] as $item)
                <li class="flex mb-6 items-center">
                  <span class="text-sm ml-2 text-(--b-background)/70 line-through">{{ $item['text'] }}</span>
                </li>
                @endforeach
                @endif
                </ul>
              @if ($elements['secondary_button'])
              @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn relative group overflow-hidden'])
              @endif
            </div>
          </div>
        </div>
        <div class="w-full lg:w-1/3 px-4 lg:pt-16">
          <div class="pb-card max-w-sm mx-auto p-10 bg-(--b-surface) border border-(--b-text)/20">
            @if ($elements['image_3'])
            <div class="flex mb-4 items-center justify-center w-10 h-10 bg-(--b-surface) rounded-full">
              @include('page-builder.partials.image', ['image' => $data['image_3'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
            </div>
            @endif
            @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
            <span class="block text-(--b-heading) mb-2">{{ $data['extra_text_9'] }}</span>
            @endif
            @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
            <p class="text-(--b-text) mb-6">{{ $data['extra_text_10'] }}</p>
            @endif
            @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
            <span class="flex items-end">{{ $data['extra_text_11'] }}</span>
            @endif
            <div class="mt-6">
              @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
              <span class="block mb-4">{{ $data['extra_text_12'] }}</span>
              @endif
              @if ($elements['items_5'] && filled($data['items_5']))
              <ul class="mb-10">
                @foreach ($data['items_5'] as $item)
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                  <span class="text-sm ml-2 text-(--b-heading)">{{ $item['text'] }}</span>
                </li>
                @endforeach
                </ul>
              @endif
              @if ($elements['link'])
              @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary relative group overflow-hidden'])
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
