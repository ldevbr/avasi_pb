<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 px-4 mb-20 lg:mb-0">
        <div class="sm:max-w-sm">
          <div class="inline-flex px-5 py-2 items-center mb-8 bg-(--b-surface) rounded-full">
            <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
            @if ($elements['badge'] && filled($data['badge']))
            <span class="uppercase text-sm text-(--b-heading) font-medium">{{ $data['badge'] }}</span>
            @endif
          </div>
          <h1 class="text-5xl sm:text-7xl md:text-8xl font-heading font-semibold text-(--b-heading) mb-18">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-2xl text-(--b-heading) mb-20">{{ $data['subtitle'] }}</p>
          @endif
          @if ($elements['image'])
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-142 w-full max-w-md rounded-4xl', 'placeholderClass' => 'h-142 w-full max-w-md rounded-4xl'])
          @endif
        </div>
      </div>
      <div class="w-full lg:w-2/3 px-4">
        <div class="lg:max-w-lg xl:max-w-3xl lg:ml-auto lg:pt-52">
          <span class="group block mb-6 w-full text-left pb-5 border-b border-(--b-text)/20">
            <div class="flex items-start justify-between">
              <div class="max-w-lg pr-4">
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <h4 class="text-3xl font-medium text-(--b-heading)">{{ $data['extra_text'] }}</h4>
                @endif
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <div class="overflow-hidden h-0 duration-500">
                    <p class="mt-5 text-lg text-(--b-heading)">{{ $data['extra_text_2'] }}</p>
                </div>
                @endif
              </div>
              <div class="shrink-0 flex w-14 h-14 items-center justify-center bg-(--b-accent) rounded-full">
                <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="16" y="7" width="2" height="16" rx="1" transform="rotate(90 16 7)" fill="white"></rect><rect x="7" width="2" height="16" rx="1" fill="white"></rect></svg>
              </div>
              <div class="hidden shrink-0 flex w-14 h-14 items-center justify-center bg-(--b-surface) rounded-full">
                <svg width="16" height="2" viewbox="0 0 16 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="16" width="2" height="16" rx="1" transform="rotate(90 16 0)" fill="white"></rect></svg>
              </div>
            </div>
          </span>
          <span class="group block mb-6 w-full text-left pb-5 border-b border-(--b-text)/20">
            <div class="flex items-start justify-between">
              <div class="max-w-lg pr-4">
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <h4 class="text-3xl font-medium text-(--b-heading)">{{ $data['extra_text_3'] }}</h4>
                @endif
                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                <div class="overflow-hidden h-0 duration-500">
                    <p class="mt-5 text-lg text-(--b-heading)">{{ $data['extra_text_4'] }}</p>
                </div>
                @endif
              </div>
              <div class="shrink-0 flex w-14 h-14 items-center justify-center bg-(--b-accent) rounded-full">
                <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="16" y="7" width="2" height="16" rx="1" transform="rotate(90 16 7)" fill="white"></rect><rect x="7" width="2" height="16" rx="1" fill="white"></rect></svg>
              </div>
              <div class="hidden shrink-0 flex w-14 h-14 items-center justify-center bg-(--b-surface) rounded-full">
                <svg width="16" height="2" viewbox="0 0 16 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="16" width="2" height="16" rx="1" transform="rotate(90 16 0)" fill="white"></rect></svg>
              </div>
            </div>
          </span>
          <span class="group block mb-6 w-full text-left pb-5 border-b border-(--b-text)/20">
            <div class="flex items-start justify-between">
              <div class="max-w-lg pr-4">
                @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                <h4 class="text-3xl font-medium text-(--b-heading)">{{ $data['extra_text_5'] }}</h4>
                @endif
                @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                <div class="overflow-hidden h-0 duration-500">
                    <p class="mt-5 text-lg text-(--b-heading)">{{ $data['extra_text_6'] }}</p>
                </div>
                @endif
              </div>
              <div class="shrink-0 flex w-14 h-14 items-center justify-center bg-(--b-accent) rounded-full">
                <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="16" y="7" width="2" height="16" rx="1" transform="rotate(90 16 7)" fill="white"></rect><rect x="7" width="2" height="16" rx="1" fill="white"></rect></svg>
              </div>
              <div class="hidden shrink-0 flex w-14 h-14 items-center justify-center bg-(--b-surface) rounded-full">
                <svg width="16" height="2" viewbox="0 0 16 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="16" width="2" height="16" rx="1" transform="rotate(90 16 0)" fill="white"></rect></svg>
              </div>
            </div>
          </span>
          <span class="group block mb-6 w-full text-left pb-5 border-b border-(--b-text)/20">
            <div class="flex items-start justify-between">
              <div class="max-w-lg pr-4">
                @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                <h4 class="text-3xl font-medium text-(--b-heading)">{{ $data['extra_text_7'] }}</h4>
                @endif
                @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                <div class="overflow-hidden h-0 duration-500">
                    <p class="mt-5 text-lg text-(--b-heading)">{{ $data['extra_text_8'] }}</p>
                </div>
                @endif
              </div>
              <div class="shrink-0 flex w-14 h-14 items-center justify-center bg-(--b-accent) rounded-full">
                <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="16" y="7" width="2" height="16" rx="1" transform="rotate(90 16 7)" fill="white"></rect><rect x="7" width="2" height="16" rx="1" fill="white"></rect></svg>
              </div>
              <div class="hidden shrink-0 flex w-14 h-14 items-center justify-center bg-(--b-surface) rounded-full">
                <svg width="16" height="2" viewbox="0 0 16 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="16" width="2" height="16" rx="1" transform="rotate(90 16 0)" fill="white"></rect></svg>
              </div>
            </div>
          </span>
          <span class="group block mb-6 w-full text-left pb-5 border-b border-(--b-text)/20">
            <div class="flex items-start justify-between">
              <div class="max-w-lg pr-4">
                @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                <h4 class="text-3xl font-medium text-(--b-heading)">{{ $data['extra_text_9'] }}</h4>
                @endif
                @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
                <div class="overflow-hidden h-0 duration-500">
                    <p class="mt-5 text-lg text-(--b-heading)">{{ $data['extra_text_10'] }}</p>
                </div>
                @endif
              </div>
              <div class="shrink-0 flex w-14 h-14 items-center justify-center bg-(--b-accent) rounded-full">
                <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="16" y="7" width="2" height="16" rx="1" transform="rotate(90 16 7)" fill="white"></rect><rect x="7" width="2" height="16" rx="1" fill="white"></rect></svg>
              </div>
              <div class="hidden shrink-0 flex w-14 h-14 items-center justify-center bg-(--b-surface) rounded-full">
                <svg width="16" height="2" viewbox="0 0 16 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="16" width="2" height="16" rx="1" transform="rotate(90 16 0)" fill="white"></rect></svg>
              </div>
            </div>
          </span>
          @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
          <span class="group relative inline-block h-16 w-full sm:w-40 bg-(--b-heading) rounded-sm text-(--b-background)">
            <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
              <div class="flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20 rounded-sm">
                <span class="text-base font-semibold uppercase">{{ $data['extra_text_11'] }}</span>
              </div>
            </div>
          </span>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
