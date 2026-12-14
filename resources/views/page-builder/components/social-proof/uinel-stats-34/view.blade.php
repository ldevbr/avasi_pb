<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -mx-4 xl:-mx-8">
      <div class="w-full sm:w-1/2 px-4 xl:px-8 mb-8 sm:mb-0">
        <div class="pb-card flex flex-col h-full bg-(--b-background)">
          <div class="h-full border-b border-(--b-text)/20">
            <div class="px-8 pt-8 pb-12">
              <div class="flex items-center justify-end mb-2">
                <span class="mr-2 bg-(--b-accent)/10 p-1 rounded-full">
                    <div class="w-2 h-2 bg-(--b-accent) rounded-full"></div>
                </span>
                <span class="mr-3 bg-(--b-surface) w-1 h-1 rounded-full">
                    <div class="w-2 h-2 bg-transparent rounded-full"></div>
                </span>
                <span class="mr-3 bg-(--b-surface) w-1 h-1 rounded-full">
                    <div class="w-2 h-2 bg-transparent rounded-full"></div>
                </span>
                <span class="bg-(--b-surface) w-1 h-1 rounded-full">
                    <div class="w-2 h-2 bg-transparent rounded-full"></div>
                </span>
              </div>
              <h2 class="pb-title mb-5 text-(--b-accent)">{{ $data['title'] }}</h2>
              @if ($elements['items'] && filled($data['items']))
              <div class="overflow-hidden">
                  <div class="mb-8 flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                      @foreach ($data['items'] as $item)
                      <div class="shrink-0 w-full snap-start">
                          <div class="sm:max-w-xs">
                            <h3 class="pb-heading mb-4 text-(--b-heading)">{{ $item['title'] }}</h3>
                            <p class="text-(--b-text)">{{ $item['text'] }}</p>
                          </div>
                      </div>
                      @endforeach
                      </div>
              </div>
              @endif
            </div>
          </div>
          <div class="lg:flex lg:items-center lg:justify-between px-8 py-8">
            <div class="mb-6 lg:mb-0">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="pb-lead mb-2">{{ $data['subtitle'] }}</p>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <div class="inline-block px-6 py-1 text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['extra_text'] }}</div>
              @endif
            </div>
            <div class="w-full lg:max-w-max">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full'])</div>
          </div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 px-4 xl:px-8">
        <div class="pb-card flex flex-col h-full bg-(--b-background)">
          <div class="h-full border-b border-(--b-text)/20">
            <div class="px-8 pt-8 pb-12">
              <div class="flex items-center justify-end mb-2">
                <span class="mr-2 bg-(--b-accent)/10 p-1 rounded-full">
                    <div class="w-2 h-2 bg-(--b-accent) rounded-full"></div>
                </span>
                <span class="mr-3 bg-(--b-surface) w-1 h-1 rounded-full">
                    <div class="w-2 h-2 bg-transparent rounded-full"></div>
                </span>
                <span class="mr-3 bg-(--b-surface) w-1 h-1 rounded-full">
                    <div class="w-2 h-2 bg-transparent rounded-full"></div>
                </span>
                <span class="bg-(--b-surface) w-1 h-1 rounded-full">
                    <div class="w-2 h-2 bg-transparent rounded-full"></div>
                </span>
              </div>
              @if ($elements['note'] && filled($data['note']))
              <h2 class="mb-5 text-(--b-accent)">{{ $data['note'] }}</h2>
              @endif
              @if ($elements['items_2'] && filled($data['items_2']))
              <div class="overflow-hidden">
                <div class="mb-8 flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    @foreach ($data['items_2'] as $item)
                    <div class="shrink-0 w-full snap-start">
                        <h3 class="pb-heading mb-4 text-(--b-heading)">{{ $item['title'] }}</h3>
                        <p class="flex text-(--b-text)">
                          <span>{{ $item['text'] }}</span>
                        </p>
                    </div>
                    @endforeach
                    </div>
              </div>
              @endif
            </div>
          </div>
          <div class="lg:flex lg:items-center lg:justify-between px-8 py-8">
            <div class="mb-6 lg:mb-0">
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <p class="text-sm mb-2">{{ $data['extra_text_2'] }}</p>
              @endif
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <div class="inline-block px-6 py-1 text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['extra_text_3'] }}</div>
              @endif
            </div>
            @if ($elements['secondary_button'])
            <div class="w-full lg:max-w-max">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn w-full'])</div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
