<div class="overflow-hidden overflow-x-clip">
  <div class="overflow-hidden">
    <div class="container px-4 mx-auto">
      <div class="max-w-2xl mx-auto text-center">
        <h1 class="font-heading mb-4 text-6xl md:text-7xl tracking-tighter text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <p class="mb-10 max-w-md mx-auto">{{ $item['text'] }}</p>
        @endforeach
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block mb-6 px-5 py-4 font-semibold tracking-tight'])
        </div>
      <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-center">
          <div class="relative z-10 flex-1">
            <div class="rounded-full">
              <div class="flex flex-wrap items-center justify-between">
                <div class="w-auto mx-auto">
                  <div class="relative py-8 w-56 text-center">
                    @if ($elements['note'] && filled($data['note']))
                    <h2 class="mb-3 text-7xl font-semibold text-(--b-background) tracking-tighter">{{ $data['note'] }}</h2>
                    @endif
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <h3 class="mb-3 text-2xl font-semibold text-(--b-background)">{{ $data['extra_text'] }}</h3>
                    @endif
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <p class="text-(--b-background) font-medium">{{ $data['extra_text_2'] }}</p>
                    @endif
                    <svg class="absolute top-0 -right-16" width="48" height="29" viewbox="0 0 48 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M46.9768 3.48213C41.8293 0.969009 36.4787 0.900369 35.2041 1.6363C32.1879 3.37769 31.3644 5.04466 29.5283 8.4754C28.4845 10.4255 27.5211 14.1488 26.0573 15.56C23.9487 17.5928 22.6869 18.5625 19.5593 18.5658C16.5467 18.569 10.9507 15.639 7.3183 17.7362C3.6859 19.8333 3.38771 26.3985 1.76915 27.333" stroke="white" stroke-width="2" stroke-linecap="round"></path>
                    </svg>
                  </div>
                </div>
                @if ($elements['image'])
                <div class="w-auto mx-auto xl:-mr-px">
                  @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'relative -right-px transform hover:translate-x-5 trannsition duration-500 w-full', 'placeholderClass' => 'relative -right-px transform hover:translate-x-5 trannsition duration-500 w-full aspect-[4/3]'])
                </div>
                @endif
              </div>
            </div>
          </div>
          @if ($elements['image_2'])
          <div class="w-auto -ml-8">
            @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'rounded-full w-full', 'placeholderClass' => 'rounded-full w-full aspect-[4/3]'])
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
