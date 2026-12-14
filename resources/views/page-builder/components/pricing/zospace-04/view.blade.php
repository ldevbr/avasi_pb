<div class="overflow-x-clip">
  <div class="pb-container pb-20">
    <h2 class="pb-title lg:mb-32 text-(--b-heading) text-center">{{ $data['title'] }}</h2>
    <div class="pb-container hidden lg:block">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <h4 class="pb-lead inline-block mb-6 text-(--b-accent)">{{ $data['subtitle'] }}</h4>
      @endif
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <p class="max-w-sm text-(--b-heading)">{{ $data['extra_text'] }}</p>
      @endif
    </div>
  </div>
  <div class="bg-(--b-accent)/10 pt-20 pb-20 2xl:pb-40">
    <div class="pb-container">
      <div class="pb-container">
        <div class="flex flex-wrap -mx-2">
          @if ($elements['items'] && filled($data['items']))
          <div class="hidden lg:block w-full lg:w-1/3 px-2">
            <ul class="text-xl">
              @foreach ($data['items'] as $item)
              <li class="mb-8">{{ $item['text'] }}</li>
              @endforeach
              </ul>
          </div>
          @endif
          @foreach ($data['plans'] as $item)
          <div class="w-full lg:w-1/3 px-2 mb-8 lg:mb-0">
            <div class="pb-card px-8 py-10 lg:-mt-72 bg-(--b-heading) text-center text-(--b-background)">
              <div class="mb-14 pb-8 border-b border-(--b-background)/20">
                <h3 class="pb-heading mb-12 text-(--b-background)">{{ $item['name'] }}</h3>
                <div class="flex justify-center">
                  <span class="text-(--b-accent)">{{ $item['text'] }}</span>
                  <p class="pb-price text-(--b-accent)">{{ $item['price'] }}</p>
                </div>
              </div>
              <ul class="mb-8">
                @foreach ($pb->lines($item['features']) as $line)
                <li class="pb-card py-4 text-lg bg-(--b-accent)/10">{{ $line }}</li>
                @endforeach
                <li class="pb-card py-4 flex items-center justify-center text-lg bg-(--b-accent)/10">
                  <span class="lg:hidden mr-2">{{ $item['extra_text'] }}</span>
                  <svg class="mr-2" width="16" height="2" viewbox="0 0 16 2" fill="none" xmlns="http://www.w3.org/2000/svg"><line y1="1.35" x2="16" y2="1.35" stroke="currentColor" stroke-width="1.3"></line></svg>
                  <span>{{ $item['extra_text_2'] }}</span>
                </li>
                <li class="py-4 flex items-center justify-center text-lg">
                  <span class="lg:hidden mr-2">{{ $item['extra_text_3'] }}</span>
                  <svg class="mr-2" width="20" height="16" viewbox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6.81671 15.0418L0 8.2251L0.90027 7.32483L6.81671 13.2413L19.0997 0.958252L20 1.85852L6.81671 15.0418Z" fill="currentColor"></path>
                  </svg>
                  <span>{{ $item['extra_text_4'] }}</span>
                </li>
                </ul>
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn'])
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
