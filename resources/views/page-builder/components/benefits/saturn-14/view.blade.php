<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-2xl mx-auto mb-20 text-center">
      <h1 class="font-heading text-5xl sm:text-6xl md:text-7xl font-bold text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="max-w-md mx-auto text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="max-w-7xl mx-auto px-8 py-18 sm:px-12 sm:p-24 bg-(--b-accent)/10 rounded-4xl">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/2 px-4 order-last lg:order-first">
          <div class="lg:max-w-sm">
            @foreach ($data['benefits'] as $item)
            <div class="flex items-center pb-12 mb-12 border-b border-(--b-text)/50">
              <div class="flex shrink-0 w-15 h-15 mr-6 items-center justify-center bg-(--b-accent)/10 rounded-full">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              </div>
              <div>
                <h3 class="text-xl font-semibold text-(--b-heading)">{{ $item['title'] }}</h3>
                <span class="text-sm text-(--b-text)">{{ $item['text'] }}</span>
              </div>
            </div>
            @endforeach
            </div>
        </div>
        <div class="w-full lg:w-1/2 px-4 mb-20 lg:mb-0">
          <div class="flex flex-col h-full justify-between lg:max-w-md ml-auto">
            <div class="mb-12">
              <h3 class="text-3xl md:text-5xl font-bold mb-5 text-(--b-heading)">
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <span>{{ $data['extra_text'] }}</span>
                @endif
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <span class="block">{{ $data['extra_text_2'] }}</span>
                @endif
              </h3>
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <p class="text-(--b-heading)">{{ $data['extra_text_3'] }}</p>
              @endif
            </div>
            <div class="flex flex-wrap items-center justify-between">
              <div class="w-full sm:w-auto mb-8 sm:mb-0 mr-4">
                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                <span class="block text-3xl font-bold text-(--b-heading) leading-tight">{{ $data['extra_text_4'] }}</span>
                @endif
                @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                <span class="text-sm text-(--b-text)">{{ $data['extra_text_5'] }}</span>
                @endif
              </div>
              <span class="relative group inline-block w-full sm:w-auto py-4 px-6 text-(--b-button-text) font-semibold bg-(--b-accent) rounded-full overflow-hidden">
                <div class="relative flex items-center justify-center">
                  @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                  <span class="mr-2">{{ $data['extra_text_6'] }}</span>
                  @endif
                  <span>
                    <svg width="13" height="13" viewbox="0 0 13 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M12.9199 0.62C12.8185 0.375651 12.6243 0.181475 12.3799 0.0799999C12.2597 0.028759 12.1306 0.00157999 11.9999 0H1.99994C1.73472 0 1.48037 0.105357 1.29283 0.292893C1.1053 0.48043 0.999939 0.734784 0.999939 1C0.999939 1.26522 1.1053 1.51957 1.29283 1.70711C1.48037 1.89464 1.73472 2 1.99994 2H9.58994L1.28994 10.29C1.19621 10.383 1.12182 10.4936 1.07105 10.6154C1.02028 10.7373 0.994141 10.868 0.994141 11C0.994141 11.132 1.02028 11.2627 1.07105 11.3846C1.12182 11.5064 1.19621 11.617 1.28994 11.71C1.3829 11.8037 1.4935 11.8781 1.61536 11.9289C1.73722 11.9797 1.86793 12.0058 1.99994 12.0058C2.13195 12.0058 2.26266 11.9797 2.38452 11.9289C2.50638 11.8781 2.61698 11.8037 2.70994 11.71L10.9999 3.41V11C10.9999 11.2652 11.1053 11.5196 11.2928 11.7071C11.4804 11.8946 11.7347 12 11.9999 12C12.2652 12 12.5195 11.8946 12.707 11.7071C12.8946 11.5196 12.9999 11.2652 12.9999 11V1C12.9984 0.869323 12.9712 0.740222 12.9199 0.62V0.62Z" fill="currentColor"></path>
                    </svg>
                  </span>
                </div>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
