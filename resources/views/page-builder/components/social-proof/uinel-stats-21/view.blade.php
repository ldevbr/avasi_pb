<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4 xl:-mx-8">
      <div class="w-full sm:w-1/2 lg:w-1/3 px-4 xl:px-8 mb-8 lg:mb-0">
        <div class="flex flex-wrap items-center py-5 px-8 mb-12 justify-between bg-(--b-background) rounded-3xl">
          <h3 class="text-xl md:text-4xl font-medium text-(--b-heading)">{{ $data['title'] }}</h3>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <div class="flex items-center justify-center px-5 py-2 font-bold text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['subtitle'] }}</div>
          @endif
        </div>
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="px-8 pt-8 pb-14 mb-12 bg-(--b-background) rounded-2xl">
          <div class="text-right mb-6">
            <span class="inline-block text-(--b-accent) hover:text-(--b-accent)">
              <svg width="13" height="3" viewbox="0 0 13 3" fill="none" xmlns="http://www.w3.org/2000/svg"><circle opacity="0.8" cx="1.5" cy="1.5" r="1.5" fill="currentColor"></circle><circle opacity="0.8" cx="6.5" cy="1.5" r="1.5" fill="currentColor"></circle><circle opacity="0.8" cx="11.5" cy="1.5" r="1.5" fill="currentColor"></circle></svg>
            </span>
          </div>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary inline-block px-6 py-1 mb-8 leading-7 font-bold tracking-tight'])
          <h3 class="mb-4 text-xl font-heading font-medium text-(--b-heading)">{{ $item['title'] }}</h3>
          <p class="mb-10 text-(--b-text)">{{ $item['text'] }}</p>
          <div class="flex flex-wrap items-center justify-between">
            <div class="flex flex-wrap items-center">
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              @include('page-builder.partials.image', ['image' => $item['image_2'], 'class' => '-ml-4 w-full', 'placeholderClass' => '-ml-4 w-full aspect-[4/3]'])
              <div class="relative flex justify-center items-center">
                <span class="absolute left-1 text-sm font-heading font-semibold">{{ $item['extra_text'] }}</span>
              </div>
            </div>
            <div class="flex">
              @include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'pb-btn-secondary flex mr-4 p-1 border border-transparent'])
              @include('page-builder.partials.button', ['button' => $item['button_3'], 'class' => 'pb-btn-secondary flex p-1 border border-transparent'])
            </div>
          </div>
        </div>
        @endforeach
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary flex items-center justify-center py-3 px-4 border border-transparent'])
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/3 px-4 xl:px-8 mb-8 lg:mb-0">
        <div class="flex flex-wrap items-center py-5 px-8 mb-12 justify-between bg-(--b-background) rounded-3xl">
          @if ($elements['note'] && filled($data['note']))
          <h3 class="text-xl md:text-4xl font-medium text-(--b-heading)">{{ $data['note'] }}</h3>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <div class="flex items-center justify-center px-5 py-2 font-bold text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['extra_text'] }}</div>
          @endif
        </div>
        @if ($elements['items_2'] && filled($data['items_2']))
        @foreach ($data['items_2'] as $item)
        <div class="px-8 pt-8 pb-14 mb-12 bg-(--b-background) rounded-2xl">
          <div class="text-right mb-6">
            <span class="inline-block text-(--b-accent) hover:text-(--b-accent)">
              <svg width="13" height="3" viewbox="0 0 13 3" fill="none" xmlns="http://www.w3.org/2000/svg"><circle opacity="0.8" cx="1.5" cy="1.5" r="1.5" fill="currentColor"></circle><circle opacity="0.8" cx="6.5" cy="1.5" r="1.5" fill="currentColor"></circle><circle opacity="0.8" cx="11.5" cy="1.5" r="1.5" fill="currentColor"></circle></svg>
            </span>
          </div>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary inline-block px-6 py-1 mb-8 leading-7 font-bold tracking-tight'])
          <h3 class="mb-4 text-xl font-heading font-medium text-(--b-heading)">{{ $item['title'] }}</h3>
          <p class="mb-10 text-(--b-text)">{{ $item['text'] }}</p>
          <div class="flex flex-wrap items-center justify-between">
            <div class="flex flex-wrap items-center">
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              @include('page-builder.partials.image', ['image' => $item['image_2'], 'class' => '-ml-4 w-full', 'placeholderClass' => '-ml-4 w-full aspect-[4/3]'])
              <div class="relative flex justify-center items-center">
                <span class="absolute left-1 text-sm font-heading font-semibold">{{ $item['extra_text'] }}</span>
              </div>
            </div>
            <div class="flex">
              @include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'pb-btn-secondary flex mr-4 p-1 border border-transparent'])
              @include('page-builder.partials.button', ['button' => $item['button_3'], 'class' => 'pb-btn-secondary flex p-1 border border-transparent'])
            </div>
          </div>
        </div>
        @endforeach
        @endif
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary flex items-center justify-center py-3 px-4 border border-transparent'])
        @endif
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/3 px-4 xl:px-8">
        <div class="flex flex-wrap items-center py-5 px-8 mb-12 justify-between bg-(--b-background) rounded-3xl">
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <h3 class="text-xl md:text-4xl font-medium text-(--b-heading)">{{ $data['extra_text_2'] }}</h3>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <div class="flex items-center justify-center px-5 py-2 font-bold text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $data['extra_text_3'] }}</div>
          @endif
        </div>
        @if ($elements['items_3'] && filled($data['items_3']))
        @foreach ($data['items_3'] as $item)
        <div class="px-8 pt-8 pb-14 mb-12 bg-(--b-background) rounded-2xl">
          <div class="text-right mb-6">
            <span class="inline-block text-(--b-accent) hover:text-(--b-accent)">
              <svg width="13" height="3" viewbox="0 0 13 3" fill="none" xmlns="http://www.w3.org/2000/svg"><circle opacity="0.8" cx="1.5" cy="1.5" r="1.5" fill="currentColor"></circle><circle opacity="0.8" cx="6.5" cy="1.5" r="1.5" fill="currentColor"></circle><circle opacity="0.8" cx="11.5" cy="1.5" r="1.5" fill="currentColor"></circle></svg>
            </span>
          </div>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary inline-block px-6 py-1 mb-8 leading-7 font-bold tracking-tight'])
          <h3 class="mb-4 text-xl font-heading font-medium text-(--b-heading)">{{ $item['title'] }}</h3>
          <p class="mb-10 text-(--b-text)">{{ $item['text'] }}</p>
          <div class="flex flex-wrap items-center justify-between">
            <div class="flex flex-wrap items-center">
              @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              @include('page-builder.partials.image', ['image' => $item['image_2'], 'class' => '-ml-4 w-full', 'placeholderClass' => '-ml-4 w-full aspect-[4/3]'])
              <div class="relative flex justify-center items-center">
                <span class="absolute left-1 text-sm font-heading font-semibold">{{ $item['extra_text'] }}</span>
              </div>
            </div>
            <div class="flex">
              @include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'pb-btn-secondary flex mr-4 p-1 border border-transparent'])
              @include('page-builder.partials.button', ['button' => $item['button_3'], 'class' => 'pb-btn-secondary flex p-1 border border-transparent'])
            </div>
          </div>
        </div>
        @endforeach
        @endif
        @if ($elements['link'])
        @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary flex items-center justify-center py-3 px-4 border border-transparent'])
        @endif
      </div>
    </div>
  </div>
</div>
