<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="pb-container max-w-2xl mb-24 text-center">
      <h1 class="pb-title text-(--b-heading) mb-8">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="pb-container">
      <div class="flex flex-wrap items-center">
        @foreach ($data['plans'] as $item)
        <div class="w-full lg:w-1/3 lg:-mr-2">
          <div class="pb-card max-w-sm mx-auto pt-6 pl-5 pr-8 pb-20 lg:pb-8 bg-(--b-background) border border-(--b-text)/20">
            <span class="pb-heading block text-(--b-text) mb-2">{{ $item['name'] }}</span>
            <span class="pb-price flex items-end">{{ $item['price'] }}</span>
            <div class="mt-7 pt-5 border-t border-(--b-text)/20">
              <ul class="mb-10">
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                  <span class="text-sm ml-2 text-(--b-heading)">{{ $item['text'] }}</span>
                </li>
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image_2'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                  <span class="text-sm ml-2 text-(--b-heading)">{{ $item['extra_text'] }}</span>
                </li>
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image_3'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                  <span class="text-sm ml-2 text-(--b-heading)">{{ $item['extra_text_2'] }}</span>
                </li>
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image_4'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                  <span class="text-sm ml-2 text-(--b-heading)">{{ $item['extra_text_3'] }}</span>
                </li>
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image_5'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                  <span class="text-sm ml-2 text-(--b-heading)">{{ $item['extra_text_4'] }}</span>
                </li>
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image_6'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                  <span class="text-sm ml-2 text-(--b-heading)">{{ $item['extra_text_5'] }}</span>
                </li>
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image_7'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                  <span class="text-sm ml-2 text-(--b-heading)">{{ $item['extra_text_6'] }}</span>
                </li>
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image_8'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                  <span class="text-sm ml-2 text-(--b-heading)">{{ $item['extra_text_7'] }}</span>
                </li>
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image_9'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                  <span class="text-sm ml-2 text-(--b-heading)">{{ $item['extra_text_8'] }}</span>
                </li>
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image_10'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                  <span class="text-sm ml-2 text-(--b-heading)">{{ $item['extra_text_9'] }}</span>
                </li>
              </ul>
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary relative group overflow-hidden'])
            </div>
          </div>
        </div>
        @endforeach
        <div class="w-full lg:w-1/3 -mt-4 lg:-mt-0">
          <div class="pb-card max-w-sm mx-auto relative pt-22 px-10 pb-16 bg-(--b-accent)">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 inline-flex items-center justify-center p-2 bg-(--b-background) rounded-full">
              <div class="text-sm shrink-0 py-4 px-5 bg-(--b-accent) rounded-full text-(--b-button-text) uppercase">{{ $data['extra_text'] }}</div>
            </div>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="text-sm block text-(--b-button-text) mb-2">{{ $data['extra_text_2'] }}</span>
            @endif
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <span class="flex items-end text-(--b-button-text)">{{ $data['extra_text_3'] }}</span>
            @endif
            <div class="mt-7 pt-5 border-t border-(--b-button-text)/20">
              @if ($elements['items'] && filled($data['items']))
              <ul class="mb-10">
                @foreach ($data['items'] as $item)
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
                  <span class="text-sm ml-2 text-(--b-button-text)">{{ $item['text'] }}</span>
                </li>
                @endforeach
                </ul>
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary relative group overflow-hidden'])
            </div>
          </div>
        </div>
        </div>
    </div>
  </div>
</div>
