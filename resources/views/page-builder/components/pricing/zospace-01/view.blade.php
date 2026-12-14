<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="mb-16 md:mb-24 text-center">
      <h2 class="pb-title mb-8 md:mb-14 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="pb-container">
      <div class="flex flex-wrap items-center -mx-3">
        @foreach ($data['plans'] as $item)
        <div class="w-full lg:w-1/3 px-3 mb-8 lg:mb-0">
          <div class="pb-card px-12 py-16 bg-(--b-surface)">
            <div class="pb-8 mb-14 border-b border-(--b-text)/20">
              <div class="flex justify-between items-center px-3">
                <h3 class="pb-heading text-(--b-heading)">{{ $item['name'] }}</h3>
                <p class="pb-price text-(--b-heading)">{{ $item['price'] }}</p>
              </div>
            </div>
            <ul class="text-lg text-(--b-heading) mb-16">
              @foreach ($pb->lines($item['features']) as $line)
              <li class="flex items-center mb-8">
                <span class="mr-6">
                  <svg width="20" height="16" viewbox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6.81671 15.0418L0 8.2251L0.90027 7.32483L6.81671 13.2413L19.0997 0.958252L20 1.85852L6.81671 15.0418Z" fill="white"></path>
                  </svg>
                </span>
                <span>{{ $line }}</span>
              </li>
              @endforeach
              </ul>
            <div class="text-center">@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary'])</div>
          </div>
        </div>
        @endforeach
        <div class="w-full lg:w-1/3 px-3 mb-8 lg:mb-0">
          <div class="pb-card px-12 py-16 bg-(--b-accent)">
            <div class="pb-8 mb-14 border-b border-(--b-button-text)/20">
              <div class="flex justify-between items-center px-3">
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <h3 class="text-(--b-button-text)">{{ $data['extra_text'] }}</h3>
                @endif
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <p class="text-(--b-button-text)">{{ $data['extra_text_2'] }}</p>
                @endif
              </div>
            </div>
            @if ($elements['items'] && filled($data['items']))
            <ul class="text-lg text-(--b-button-text) mb-16">
              @foreach ($data['items'] as $item)
              <li class="flex items-center mb-8">
                <span class="mr-6">
                  <svg width="20" height="16" viewbox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6.81671 15.0418L0 8.2251L0.90027 7.32483L6.81671 13.2413L19.0997 0.958252L20 1.85852L6.81671 15.0418Z" fill="white"></path>
                  </svg>
                </span>
                <span>{{ $item['text'] }}</span>
              </li>
              @endforeach
              </ul>
            @endif
            <div class="text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])</div>
          </div>
        </div>
        </div>
    </div>
  </div>
</div>
