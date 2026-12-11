<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-16 md:mb-24 text-center">
      <h2 class="mb-8 md:mb-14 text-5xl lg:text-6xl 2xl:text-7xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-lg text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="max-w-6xl mx-auto">
      <div class="lg:pl-24 pt-12 lg:pt-24 pb-14 mb-10 bg-(--b-background) rounded-xl border-12 border-(--b-text)/20">
        <div class="flex flex-wrap -mx-4">
          <div class="w-full lg:w-7/12 px-4 mb-4 lg:mb-0">
            <div class="px-8 lg:pl-0 max-w-xl">
              <div class="flex items-center mb-8">
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <h2 class="mr-16 text-3xl md:text-4xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text'] }}</h2>
                @endif
                <span class="hidden lg:inline-block w-full py-px bg-(--b-surface)"></span>
              </div>
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <p class="mb-6 text-lg text-(--b-heading)">{{ $data['extra_text_2'] }}</p>
              @endif
              @if ($elements['items'] && filled($data['items']))
              <ul class="flex flex-wrap text-left -mx-4 text-(--b-heading) text-base lg:text-lg">
                @foreach ($data['items'] as $item)
                <li class="w-full lg:w-1/2 px-4 mb-6 flex items-center">
                  <svg class="w-5 h-4 mr-6" width="20" height="16" viewbox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6.81671 15.0418L0 8.2251L0.90027 7.32483L6.81671 13.2413L19.0997 0.958252L20 1.85852L6.81671 15.0418Z" fill="white"></path>
                  </svg>
                  <span>{{ $item['text'] }}</span>
                </li>
                @endforeach
                </ul>
              @endif
            </div>
          </div>
          <div class="w-full lg:w-5/12 px-4">
            <div class="h-full text-center">
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <h3 class="mb-3 text-lg font-bold text-(--b-accent)">{{ $data['extra_text_3'] }}</h3>
              @endif
              <div class="mb-1 flex justify-center font-bold text-(--b-heading)">
                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                <span class="self-start inline-block mr-1 text-xl">{{ $data['extra_text_4'] }}</span>
                @endif
                @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                <p class="self-end text-5xl">{{ $data['extra_text_5'] }}</p>
                @endif
              </div>
              @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
              <p class="mb-10 text-lg text-(--b-heading)">{{ $data['extra_text_6'] }}</p>
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn px-12 py-5 font-bold'])
            </div>
          </div>
        </div>
      </div>
      <div class="lg:pl-24 pt-12 lg:pt-24 pb-14 bg-(--b-background) rounded-xl border-12 border-(--b-text)/20">
        <div class="flex flex-wrap -mx-4">
          <div class="w-full lg:w-7/12 px-4 mb-4 lg:mb-0">
            <div class="px-8 lg:pl-0 max-w-xl">
              <div class="flex items-center mb-8">
                @if ($elements['note'] && filled($data['note']))
                <h2 class="mr-16 text-3xl md:text-4xl font-bold font-heading text-(--b-heading)">{{ $data['note'] }}</h2>
                @endif
                <span class="hidden lg:inline-block w-full py-px bg-(--b-surface)"></span>
              </div>
              @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
              <p class="mb-6 text-lg text-(--b-heading)">{{ $data['extra_text_7'] }}</p>
              @endif
              @if ($elements['items_2'] && filled($data['items_2']))
              <ul class="flex flex-wrap text-left -mx-4 text-(--b-heading) text-base lg:text-lg">
                @foreach ($data['items_2'] as $item)
                <li class="w-full lg:w-1/2 px-4 mb-6 flex items-center">
                  <svg class="w-5 h-4 mr-6" width="20" height="16" viewbox="0 0 20 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6.81671 15.0418L0 8.2251L0.90027 7.32483L6.81671 13.2413L19.0997 0.958252L20 1.85852L6.81671 15.0418Z" fill="white"></path>
                  </svg>
                  <span class="font-medium">{{ $item['text'] }}</span>
                </li>
                @endforeach
                </ul>
              @endif
            </div>
          </div>
          <div class="w-full lg:w-5/12 px-4">
            <div class="h-full text-center">
              @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
              <h3 class="mb-3 text-lg font-bold text-(--b-accent)">{{ $data['extra_text_8'] }}</h3>
              @endif
              <div class="mb-1 flex justify-center font-bold text-(--b-heading)">
                @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                <span class="self-start inline-block mr-1 text-xl">{{ $data['extra_text_9'] }}</span>
                @endif
                @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
                <p class="self-end text-5xl">{{ $data['extra_text_10'] }}</p>
                @endif
              </div>
              @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
              <p class="mb-10 text-lg text-(--b-heading)">{{ $data['extra_text_11'] }}</p>
              @endif
              @if ($elements['secondary_button'])
              @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn px-12 py-5 font-bold'])
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
