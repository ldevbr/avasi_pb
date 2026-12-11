<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="relative px-10 py-12 xl:py-16 xl:px-20 mb-8 sm:mb-14 bg-(--b-accent) overflow-hidden rounded-3xl">
      <div class="relative z-10">
        <h2 class="mb-5 text-5xl md:text-7xl text-(--b-button-text) font-heading font-semibold">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-button-text) max-w-xs font-medium">{{ $data['subtitle'] }}</p>
        @endif
      </div>
    </div>
    <div class="flex flex-wrap -mx-4">
      <div class="w-full sm:w-1/2 lg:w-1/3 px-4 mb-8 sm:mb-0">
        <div class="p-10 bg-(--b-heading) rounded-2xl text-(--b-background)">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn flex items-center py-3 px-9 leading-7 font-heading font-medium'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'flex items-center py-3 px-9 leading-7 font-heading font-medium rounded-4xl hover:bg-(--b-accent)/10'])
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'flex items-center py-3 px-9 leading-7 font-heading font-medium rounded-4xl hover:bg-(--b-accent)/10'])
          @endif
          @if ($elements['link_2'])
          @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'flex items-center py-3 px-9 leading-7 font-heading font-medium rounded-4xl hover:bg-(--b-accent)/10'])
          @endif
          @if ($elements['link_3'])
          @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'flex items-center py-3 px-9 leading-7 font-heading font-medium rounded-4xl hover:bg-(--b-accent)/10'])
          @endif
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-2/3 px-4">
        <div class="mb-6">
          <div class="flex flex-wrap items-start p-10 xl:px-20 xl:py-12 bg-(--b-heading) rounded-2xl text-(--b-background)">
            <div class="w-full sm:w-auto mb-2 sm:mb-0">
            </div>
            <div class="w-full sm:flex-1">
              <div>
                @if ($elements['note'] && filled($data['note']))
                <h3 class="mb-2 text-3xl font-heading font-medium text-(--b-heading)">{{ $data['note'] }}</h3>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <p class="text-(--b-background)/70">{{ $data['extra_text'] }}</p>
                @endif
              </div>
            </div>
          </div>
        </div>
        <span class="relative block mb-6 p-10 xl:px-20 xl:py-7 bg-(--b-heading) w-full rounded-2xl border border-transparent hover:border-(--b-background)/20 cursor-pointer text-(--b-background)">
            <div class="flex flex-wrap items-center">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <div class="flex-1">
              <h2 class="text-xl font-heading font-medium text-left text-(--b-heading)">{{ $data['extra_text_2'] }}</h2>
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
          <div class="overflow-hidden h-0 duration-500">
            <p class="text-(--b-background)/70 text-left mt-4 max-w-md">{{ $data['extra_text_3'] }}</p>
          </div>
          @endif
        </span>
        <div class="mb-6">
            <span class="relative block p-10 xl:px-20 xl:py-7 bg-(--b-heading) w-full rounded-2xl border border-transparent hover:border-(--b-background)/20 cursor-pointer text-(--b-background)">
                <div class="flex flex-wrap items-center">
                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                <div class="flex-1">
                  <h2 class="text-xl font-heading font-medium text-left text-(--b-heading)">{{ $data['extra_text_4'] }}</h2>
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
              @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
              <div class="overflow-hidden h-0 duration-500">
                <p class="text-(--b-background)/70 text-left mt-4 max-w-md">{{ $data['extra_text_5'] }}</p>
              </div>
              @endif
            </span>
        </div>
        <span class="relative block mb-6 p-10 xl:px-20 xl:py-7 bg-(--b-heading) w-full rounded-2xl border border-transparent hover:border-(--b-background)/20 cursor-pointer text-(--b-background)">
            <div class="flex flex-wrap items-center">
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <div class="flex-1">
              <h2 class="text-xl font-heading font-medium text-left text-(--b-heading)">{{ $data['extra_text_6'] }}</h2>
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
          @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
          <div class="overflow-hidden h-0 duration-500">
            <p class="text-(--b-background)/70 text-left mt-4 max-w-md">{{ $data['extra_text_7'] }}</p>
          </div>
          @endif
        </span>
        <span class="relative block p-10 xl:px-20 xl:py-7 bg-(--b-heading) w-full rounded-2xl border border-transparent hover:border-(--b-background)/20 cursor-pointer text-(--b-background)">
            <div class="flex flex-wrap items-center">
            @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
            <div class="flex-1">
              <h2 class="text-xl font-heading font-medium text-left text-(--b-heading)">{{ $data['extra_text_8'] }}</h2>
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
          @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
          <div class="overflow-hidden h-0 duration-500">
            <p class="text-(--b-background)/70 text-left mt-4 max-w-md">{{ $data['extra_text_9'] }}</p>
          </div>
          @endif
        </span>
      </div>
    </div>
  </div>
</div>
