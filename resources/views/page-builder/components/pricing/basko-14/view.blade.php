<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-2xl mx-auto text-center mb-20">
      <h2 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -m-6">
      <div class="w-full md:w-1/2 lg:w-1/3 p-6">
        <div class="pb-card h-full bg-(--b-background) border border-(--b-text)/20 transform hover:-translate-y-2 transition duration-500">
          <div class="p-12 border-b border-(--b-text)/20">
            <div class="pr-9">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <h4 class="mb-6 text-(--b-heading)">{{ $data['extra_text'] }}</h4>
              @endif
              @foreach ($data['plans'] as $item)
              <p class="pb-price mb-2">{{ $item['price'] }}</p>
              @endforeach
              </div>
          </div>
          <div class="p-12 pb-11">
            @if ($elements['items'] && filled($data['items']))
            <ul class="-m-1.5 mb-11">
              @foreach ($data['items'] as $item)
              <li class="flex items-center p-1.5">
                <div class="mr-3 inline-block">
                  <svg width="7" height="7" viewbox="0 0 7 7" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="3.5" cy="3.5" r="3.5" fill="currentColor"></circle></svg>
                </div>
                <span>{{ $item['text'] }}</span>
              </li>
              @endforeach
              </ul>
            @endif
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mb-4 w-full'])
            @if ($elements['note'] && filled($data['note']))
            <span class="text-sm text-(--b-text)">{{ $data['note'] }}</span>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 p-6">
        <div class="p-px overflow-hidden rounded-2xl transform hover:-translate-y-2 transition duration-500 relative">
          @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
          <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
          <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
          @endif
          <div class="pb-card h-full bg-(--b-background) relative">
            <div class="p-12 relative">
              @if ($elements['background_2'] && ($background2Url = $pb->image($data['background_2'])))
              <img src="{{ $background2Url }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
              <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
              @endif
              <div class="pr-9 relative">
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <h4 class="mb-6 text-(--b-heading)">{{ $data['extra_text_2'] }}</h4>
                @endif
                @if ($elements['items_2'] && filled($data['items_2']))
                @foreach ($data['items_2'] as $item)
                <p class="mb-2 text-(--b-heading)">{{ $item['text'] }}</p>
                @endforeach
                @endif
                </div>
            </div>
            <div class="p-12 pb-11">
              @if ($elements['items_3'] && filled($data['items_3']))
              <ul class="-m-1.5 mb-11">
                @foreach ($data['items_3'] as $item)
                <li class="flex items-center p-1.5">
                  <div class="mr-3 inline-block">
                    <svg width="7" height="7" viewbox="0 0 7 7" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="3.5" cy="3.5" r="3.5" fill="currentColor"></circle></svg>
                  </div>
                  <span>{{ $item['text'] }}</span>
                </li>
                @endforeach
                </ul>
              @endif
              @if ($elements['secondary_button'])
              @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn mb-4 w-full'])
              @endif
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <span class="text-sm text-(--b-text)">{{ $data['extra_text_3'] }}</span>
              @endif
            </div>
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 p-6">
        <div class="pb-card flex flex-col justify-between h-full bg-(--b-background) border border-(--b-text)/20 transform hover:-translate-y-2 transition duration-500">
          <div class="p-12 border-(--b-text)/20">
            <div class="pr-9">
              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
              <h4 class="mb-6 text-(--b-heading)">{{ $data['extra_text_4'] }}</h4>
              @endif
              @if ($elements['items_4'] && filled($data['items_4']))
              @foreach ($data['items_4'] as $item)
              <p class="mb-2">{{ $item['text'] }}</p>
              @endforeach
              @endif
              </div>
          </div>
          @if ($elements['link'])
          <div class="p-12 pb-11">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary w-full'])</div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
