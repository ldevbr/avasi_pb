<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex items-center">
      <span class="shrink-0 hidden lg:block w-16 h-16 p-5 rounded-full bg-(--b-heading) text-(--b-background)">
        <svg class="text-(--b-background)/70 hover:text-(--b-background)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
      </span>
      <div class="overflow-hidden">
        <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            <div class="shrink-0 w-full p-5 snap-start">
                <div class="max-w-2xl mb-14 mx-auto text-center">
                    <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-(--b-heading)">{{ $data['title'] }}</h2>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <p class="mb-6 text-lg text-(--b-heading)">{{ $data['subtitle'] }}</p>
                    @endif
                    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-full sm:w-auto px-6 py-2 text-sm font-bold leading-loose'])
                </div>
            </div>
            <div class="shrink-0 w-full p-5 snap-start">
                <div class="max-w-2xl mb-14 mx-auto text-center">
                    @if ($elements['note'] && filled($data['note']))
                    <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-(--b-heading)">{{ $data['note'] }}</h2>
                    @endif
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <p class="mb-6 text-lg text-(--b-heading)">{{ $data['extra_text'] }}</p>
                    @endif
                    @if ($elements['secondary_button'])
                    @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block w-full sm:w-auto px-6 py-2 text-sm font-bold leading-loose'])
                    @endif
                </div>
            </div>
            <div class="shrink-0 w-full p-5 snap-start">
                <div class="max-w-2xl mb-14 mx-auto text-center">
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-(--b-heading)">{{ $data['extra_text_2'] }}</h2>
                    @endif
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <p class="mb-6 text-lg text-(--b-heading)">{{ $data['extra_text_3'] }}</p>
                    @endif
                    @if ($elements['link'])
                    @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary inline-block w-full sm:w-auto px-6 py-2 text-sm font-bold leading-loose'])
                    @endif
                </div>
            </div>
            <div class="shrink-0 w-full p-5 snap-start">
                <div class="max-w-2xl mb-14 mx-auto text-center">
                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                    <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-(--b-heading)">{{ $data['extra_text_4'] }}</h2>
                    @endif
                    @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                    <p class="mb-6 text-lg text-(--b-heading)">{{ $data['extra_text_5'] }}</p>
                    @endif
                    @if ($elements['link_2'])
                    @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary inline-block w-full sm:w-auto px-6 py-2 text-sm font-bold leading-loose'])
                    @endif
                </div>
            </div>
        </div>
    </div>
      <span class="shrink-0 hidden lg:block w-16 h-16 p-5 rounded-full bg-(--b-heading) text-(--b-background)">
        <svg class="text-(--b-background)/70 hover:text-(--b-background)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
      </span>
    </div>
    <div class="w-full text-center">
      <span class="w-3 h-3 mr-2 rounded-full bg-(--b-heading) border border-(--b-background)/20 text-(--b-background)"></span>
      <span class="w-3 h-3 mr-2 rounded-full border border-(--b-text)/20"></span>
      <span class="w-3 h-3 mr-2 rounded-full border border-(--b-text)/20"></span>
      <span class="w-3 h-3 rounded-full border border-(--b-text)/20"></span>
    </div>
  </div>
</div>
