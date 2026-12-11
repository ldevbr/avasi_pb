<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-md mx-auto lg:max-w-none">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-3/5 px-4 mb-16 lg:mb-0">
          <div class="max-w-2xl">
            <h3 class="font-heading text-4xl sm:text-5xl font-bold text-(--b-heading) mb-12">{{ $data['title'] }}</h3>
            <div class="flex flex-col sm:flex-row flex-wrap sm:items-center">
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'relative group inline-block h-12 w-full sm:w-auto mb-3 sm:mb-0 sm:mr-4 px-7 py-3 text-center font-bold text-(--b-background) transition duration-200 overflow-hidden'])
              @if ($elements['secondary_button'])
              @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block h-full px-6 py-3 text-center font-bold bg-transparent border-2'])
              @endif
            </div>
          </div>
        </div>
        @if ($elements['items'] && filled($data['items']))
        <div class="w-full lg:w-2/5 px-4">
          <div class="lg:flex pt-16 lg:pt-0 lg:pl-16 relative">
            <div class="max-w-xs">
              @foreach ($data['items'] as $item)
              <div class="flex mb-8 align-items-start">
                <span>
                  <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <g opacity="0.7">
                      <path d="M5 13L9 17L19 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </g>
                  </svg>
                </span>
                <div class="pl-4">
                  <p class="font-medium text-(--b-heading)">{{ $item['text'] }}</p>
                </div>
              </div>
              @endforeach
              </div>
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
