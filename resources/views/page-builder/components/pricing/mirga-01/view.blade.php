<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="mb-12 md:mb-20 max-w-3xl">
      <h1 class="pb-title mb-10 text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="pb-container">
      <div class="mx-auto overflow-x-auto overflow-y-hidden">
        <div class="min-w-max">
          <div class="flex flex-wrap">
            <div class="w-1/3 p-3">
              <div class="flex flex-wrap">
                <div class="w-full">
                  <div></div>
                </div>
                <div class="w-full">
                  <div>
                    <div class="w-64">
                      @if ($elements['extra_text'] && filled($data['extra_text']))
                      <h5 class="mb-4 text-(--b-heading)">{{ $data['extra_text'] }}</h5>
                      @endif
                      @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                      <p class="text-(--b-text)">{{ $data['extra_text_2'] }}</p>
                      @endif
                    </div>
                  </div>
                </div>
                @if ($elements['items'] && filled($data['items']))
                @foreach ($data['items'] as $item)
                <div class="w-full">
                  <div class="py-6 flex flex-col justify-end">
                    <p class="text-(--b-heading)">{{ $item['text'] }}</p>
                  </div>
                </div>
                @endforeach
                @endif
                <div class="w-full"></div>
              </div>
            </div>
            @foreach ($data['plans'] as $item)
            <div class="w-1/3 p-3">
              <div class="w-full">
                <div class="pb-card flex items-center px-10 bg-(--b-surface) border-b border-(--b-text)/20">
                  <h5 class="pb-heading text-(--b-heading)">{{ $item['name'] }}</h5>
                </div>
              </div>
              <div class="w-full">
                <div class="px-10 pt-14 flex flex-col justify-center bg-(--b-surface)">
                  <h5 class="pb-price text-(--b-heading)">{{ $item['price'] }}</h5>
                </div>
              </div>
              @foreach ($pb->lines($item['features']) as $line)
              <div class="w-full">
                <div class="px-10 py-6 flex flex-col justify-end bg-(--b-surface)">
                  <div class="flex items-center -m-2">
                    <div class="w-auto p-2">
                      <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="white"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="white"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="white"></line></svg>
                    </div>
                    <div class="w-auto p-2">
                      <p class="text-(--b-heading) font-medium tracking-tight">{{ $line }}</p>
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
              <div class="w-full">
                <div>
                  <div class="pb-card bg-(--b-surface) w-full h-full"></div>
                </div>
              </div>
            </div>
            @endforeach
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
