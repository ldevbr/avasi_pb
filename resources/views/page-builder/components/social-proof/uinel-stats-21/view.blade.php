  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4 xl:-mx-8">
      @foreach ($data['items'] as $item)
      <div class="w-full sm:w-1/2 lg:w-1/3 px-4 xl:px-8 mb-8 lg:mb-0">
        <div class="pb-card flex flex-wrap items-center py-5 px-8 mb-12 justify-between bg-(--b-background)">
          <h3 class="pb-heading text-(--b-heading)">{{ $item['title'] }}</h3>
          <div class="flex items-center justify-center px-5 py-2 font-bold text-(--b-button-text) bg-(--b-accent) rounded-full">{{ $loop->iteration }}</div>
        </div>
        <div class="pb-card px-8 pt-8 pb-14 mb-12 bg-(--b-background)">
          <div class="text-right mb-6">
            <span class="inline-block text-(--b-accent) hover:text-(--b-accent)">
              <svg width="13" height="3" viewbox="0 0 13 3" fill="none" xmlns="http://www.w3.org/2000/svg"><circle opacity="0.8" cx="1.5" cy="1.5" r="1.5" fill="currentColor"></circle><circle opacity="0.8" cx="6.5" cy="1.5" r="1.5" fill="currentColor"></circle><circle opacity="0.8" cx="11.5" cy="1.5" r="1.5" fill="currentColor"></circle></svg>
            </span>
          </div>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary mb-8'])
          <h3 class="mb-4 text-(--b-heading)">{{ $item['text'] }}</h3>
          <p class="mb-10 text-(--b-text)">{{ $item['extra_text'] }}</p>
          <div class="flex flex-wrap items-center justify-between">
            <div class="flex flex-wrap items-center">
              @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
              @include('page-builder.partials.image', ['image' => $item['image_2'], 'role' => 'photo', 'frame' => '-ml-4 w-full aspect-[4/3] max-h-[40rem]'])
              <div class="relative flex justify-center items-center">
                <span class="text-sm absolute left-1">{{ $item['extra_text_2'] }}</span>
              </div>
            </div>
            <div class="flex">
              @include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'pb-btn-secondary mr-4 border-transparent'])
              @include('page-builder.partials.button', ['button' => $item['button_3'], 'class' => 'pb-btn-secondary border-transparent'])
            </div>
          </div>
        </div>
        <div class="pb-card px-8 pt-8 pb-14 mb-14 bg-(--b-background)">
          <div class="text-right mb-6">
            <span class="inline-block text-(--b-accent) hover:text-(--b-accent)">
              <svg width="13" height="3" viewbox="0 0 13 3" fill="none" xmlns="http://www.w3.org/2000/svg"><circle opacity="0.8" cx="1.5" cy="1.5" r="1.5" fill="currentColor"></circle><circle opacity="0.8" cx="6.5" cy="1.5" r="1.5" fill="currentColor"></circle><circle opacity="0.8" cx="11.5" cy="1.5" r="1.5" fill="currentColor"></circle></svg>
            </span>
          </div>
          @include('page-builder.partials.button', ['button' => $item['button_4'], 'class' => 'pb-btn-secondary mb-8'])
          <h3 class="mb-4 text-(--b-heading)">{{ $item['extra_text_3'] }}</h3>
          <p class="mb-10 text-(--b-text)">{{ $item['extra_text_4'] }}</p>
          <div class="flex flex-wrap items-center justify-between">
            <div class="flex flex-wrap items-center">
              @include('page-builder.partials.image', ['image' => $item['image_3'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
              @include('page-builder.partials.image', ['image' => $item['image_4'], 'role' => 'photo', 'frame' => '-ml-4 w-full aspect-[4/3] max-h-[40rem]'])
              <div class="relative flex justify-center items-center">
                <span class="text-sm absolute left-1">{{ $item['extra_text_5'] }}</span>
              </div>
            </div>
            <div class="flex">
              @include('page-builder.partials.button', ['button' => $item['button_5'], 'class' => 'pb-btn-secondary mr-4 border-transparent'])
              @include('page-builder.partials.button', ['button' => $item['button_6'], 'class' => 'pb-btn-secondary border-transparent'])
            </div>
          </div>
        </div>
        @include('page-builder.partials.button', ['button' => $item['button_7'], 'class' => 'pb-btn-secondary border-transparent'])
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
