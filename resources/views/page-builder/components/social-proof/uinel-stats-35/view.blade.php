<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="pb-card relative px-10 py-12 xl:py-16 xl:px-20 mb-8 sm:mb-14 bg-(--b-heading)/10 overflow-hidden">
      <div class="relative z-10">
        <h2 class="pb-title mb-5 text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-(--b-heading) max-w-xs">{{ $data['subtitle'] }}</p>
        @endif
      </div>
    </div>
    <div class="flex flex-wrap -mx-4">
      <div class="w-full sm:w-1/2 lg:w-1/3 px-4 mb-8 sm:mb-0">
        <div class="pb-card p-10 bg-(--b-heading) text-(--b-background)">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link flex items-center py-3 px-9 rounded-4xl text-(--b-background)'])
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link flex items-center py-3 px-9 rounded-4xl text-(--b-background)'])
          @endif
          @if ($elements['link_2'])
          @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link flex items-center py-3 px-9 rounded-4xl text-(--b-background)'])
          @endif
          @if ($elements['link_3'])
          @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-link flex items-center py-3 px-9 rounded-4xl text-(--b-background)'])
          @endif
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-2/3 px-4">
        <div class="mb-6">
          <div class="pb-card flex flex-wrap items-start p-10 xl:px-20 xl:py-12 bg-(--b-heading) text-(--b-background)">
            <div class="w-full sm:w-auto mb-2 sm:mb-0">
            </div>
            <div class="w-full sm:flex-1">
              <div>
                @if ($elements['note'] && filled($data['note']))
                <h3 class="mb-2 text-(--b-background)">{{ $data['note'] }}</h3>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <p class="text-(--b-background)">{{ $data['extra_text'] }}</p>
                @endif
              </div>
            </div>
          </div>
        </div>
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="pb-card relative block mb-6 p-10 xl:px-20 xl:py-7 bg-(--b-heading) w-full border border-transparent hover:border-(--b-text)/20 cursor-pointer text-(--b-background)">
            <div class="flex flex-wrap items-center">
            <div class="flex-1">
              <h2 class="pb-heading text-left text-(--b-background)">{{ $item['title'] }}</h2>
            </div>
            <div class="w-auto">
                <span class="inline-block transform">
                    <svg width="12" height="8" viewbox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10.4594 0.289848C10.8128 -0.096616 11.3841 -0.096616 11.7349 0.289848C12.0871 0.676312 12.0897 1.30071 11.7349 1.68718L6.63794 7.21015C6.28579 7.59662 5.71584 7.59662 5.36108 7.21015L0.264109 1.68718C-0.0880363 1.30215 -0.0880363 0.676312 0.264109 0.289848C0.617558 -0.096616 1.18882 -0.096616 1.53966 0.289848L6.00147 4.81927L10.4594 0.289848Z" fill="black"></path>
                    </svg>
                </span>
            </div>
          </div>
          <div class="duration-500">
            <p class="text-(--b-background) text-left mt-4 max-w-md">{{ $item['text'] }}</p>
          </div>
        </div>
        @endforeach
        @endif
        <div class="mb-6">
            <div class="pb-card relative block p-10 xl:px-20 xl:py-7 bg-(--b-heading) w-full border border-transparent hover:border-(--b-text)/20 cursor-pointer text-(--b-background)">
                <div class="flex flex-wrap items-center">
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <div class="flex-1">
                  <h2 class="text-left text-(--b-background)">{{ $data['extra_text_2'] }}</h2>
                </div>
                @endif
                <div class="w-auto">
                    <span class="inline-block transform">
                        <svg width="12" height="8" viewbox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M10.4594 0.289848C10.8128 -0.096616 11.3841 -0.096616 11.7349 0.289848C12.0871 0.676312 12.0897 1.30071 11.7349 1.68718L6.63794 7.21015C6.28579 7.59662 5.71584 7.59662 5.36108 7.21015L0.264109 1.68718C-0.0880363 1.30215 -0.0880363 0.676312 0.264109 0.289848C0.617558 -0.096616 1.18882 -0.096616 1.53966 0.289848L6.00147 4.81927L10.4594 0.289848Z" fill="black"></path>
                        </svg>
                    </span>
                </div>
              </div>
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <div class="duration-500">
                <p class="text-(--b-background) text-left mt-4 max-w-md">{{ $data['extra_text_3'] }}</p>
              </div>
              @endif
            </div>
        </div>
        </div>
    </div>
  </div>
</div>
