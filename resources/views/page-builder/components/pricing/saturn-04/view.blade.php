<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-2xl lg:max-w-5xl mx-auto mb-24 text-center">
      <h1 class="font-heading text-4xl sm:text-6xl lg:text-7xl font-bold text-(--b-heading) mb-8">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="max-w-5xl mx-auto">
      <div class="flex flex-wrap items-center">
        @foreach ($data['plans'] as $item)
        <div class="w-full lg:w-1/3 lg:-mr-2">
          <div class="max-w-sm mx-auto pt-6 pl-5 pr-8 pb-20 lg:pb-8 bg-(--b-background) border border-(--b-text)/20 rounded-t-4xl lg:rounded-t-none lg:rounded-l-4xl">
            <span class="block text-sm font-semibold text-(--b-text) mb-2">{{ $item['name'] }}</span>
            <span class="flex items-end">{{ $item['price'] }}</span>
            <div class="mt-7 pt-5 border-t border-(--b-text)/20">
              <ul class="mb-10">
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                  <span class="ml-2 text-sm text-(--b-heading)">{{ $item['text'] }}</span>
                </li>
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image_2'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                  <span class="ml-2 text-sm text-(--b-heading)">{{ $item['extra_text'] }}</span>
                </li>
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image_3'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                  <span class="ml-2 text-sm text-(--b-heading)">{{ $item['extra_text_2'] }}</span>
                </li>
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image_4'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                  <span class="ml-2 text-sm text-(--b-heading)">{{ $item['extra_text_3'] }}</span>
                </li>
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image_5'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                  <span class="ml-2 text-sm text-(--b-heading)">{{ $item['extra_text_4'] }}</span>
                </li>
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image_6'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                  <span class="ml-2 text-sm text-(--b-heading)">{{ $item['extra_text_5'] }}</span>
                </li>
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image_7'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                  <span class="ml-2 text-sm text-(--b-heading)">{{ $item['extra_text_6'] }}</span>
                </li>
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image_8'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                  <span class="ml-2 text-sm text-(--b-heading)">{{ $item['extra_text_7'] }}</span>
                </li>
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image_9'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                  <span class="ml-2 text-sm text-(--b-heading)">{{ $item['extra_text_8'] }}</span>
                </li>
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image_10'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                  <span class="ml-2 text-sm text-(--b-heading)">{{ $item['extra_text_9'] }}</span>
                </li>
              </ul>
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary relative group inline-block py-4 px-5 text-sm text-center font-semibold border overflow-hidden'])
            </div>
          </div>
        </div>
        @endforeach
        <div class="w-full lg:w-1/3 -mt-4 lg:-mt-0">
          <div class="max-w-sm mx-auto relative pt-22 px-10 pb-16 bg-(--b-accent) rounded-4xl">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 inline-flex items-center justify-center p-2 bg-(--b-background) rounded-full">
              <div class="shrink-0 py-4 px-5 bg-(--b-accent) rounded-full text-sm text-(--b-button-text) font-semibold uppercase">{{ $data['extra_text'] }}</div>
            </div>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="block text-sm font-semibold text-(--b-button-text) mb-2">{{ $data['extra_text_2'] }}</span>
            @endif
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <span class="flex items-end text-(--b-button-text)">{{ $data['extra_text_3'] }}</span>
            @endif
            <div class="mt-7 pt-5 border-t border-(--b-button-text)/20">
              @if ($elements['items'] && filled($data['items']))
              <ul class="mb-10">
                @foreach ($data['items'] as $item)
                <li class="flex mb-6 items-center">
                  @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                  <span class="ml-2 text-sm text-(--b-button-text)">{{ $item['text'] }}</span>
                </li>
                @endforeach
                </ul>
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary relative group inline-block py-4 px-5 text-sm text-center font-semibold overflow-hidden'])
            </div>
          </div>
        </div>
        </div>
    </div>
  </div>
</div>
