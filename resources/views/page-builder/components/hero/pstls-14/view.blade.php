<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative flex">
    <div class="mx-auto w-full xl:w-11/12">
      <div class="relative container px-4 mx-auto">
        <div class="flex flex-wrap lg:justify-between">
          <div class="relative hidden lg:flex items-center top-0 left-0 -ml-24 pr-32 w-full lg:w-auto">
            <div class="absolute flex">
              @if ($elements['link'])
              @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'mr-14 text-xs font-bold text-(--b-background) hover:text-(--b-background)'])
              @endif
              @if ($elements['link_2'])
              @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'mr-14 text-xs font-bold text-(--b-background) hover:text-(--b-background)'])
              @endif
              @if ($elements['link_3'])
              @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'text-xs font-bold text-(--b-background) hover:text-(--b-background)'])
              @endif
            </div>
          </div>
          <div class="w-full lg:w-5/12 mb-6">
            <div class="flex flex-col items-center">
              @if ($elements['image'])
              <div class="mb-9">@include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])</div>
              @endif
              <ul class="flex justify-center items-center">
                <li class="mr-3">
                <li class="mr-3">
                <li class="mr-3">
                <li>
              </ul>
            </div>
          </div>
          <div class="w-full lg:w-5/12 flex items-center">
            <div class="overflow-hidden">
            <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="shrink-0 w-full p-3 snap-start">
                    <div class="max-w-lg mx-auto">
                      <h1 class="text-5xl lg:text-6xl font-heading mb-6 text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
                      @if ($elements['extra_text'] && filled($data['extra_text']))
                      <p class="leading-8 md:max-w-md xl:max-w-sm mb-6 text-(--b-heading)">{{ $data['extra_text'] }}</p>
                      @endif
                      <div class="ml-auto">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-full md:w-auto text-center px-8 py-3 font-bold'])</div>
                    </div>
                </div>
                <div class="shrink-0 w-full p-3 snap-start">
                    <div class="max-w-lg mx-auto">
                      @if ($elements['note'] && filled($data['note']))
                      <h1 class="text-5xl lg:text-6xl font-heading mb-6 text-(--b-heading)">{{ $data['note'] }}</h1>
                      @endif
                      @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                      <p class="leading-8 md:max-w-md xl:max-w-sm mb-6 text-(--b-heading)">{{ $data['extra_text_2'] }}</p>
                      @endif
                      @if ($elements['secondary_button'])
                      <div class="ml-auto">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block w-full md:w-auto text-center px-8 py-3 font-bold'])</div>
                      @endif
                    </div>
                </div>
                <div class="shrink-0 w-full p-3 snap-start">
                    <div class="max-w-lg mx-auto">
                      @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                      <h1 class="text-5xl lg:text-6xl font-heading mb-6 text-(--b-heading)">{{ $data['extra_text_3'] }}</h1>
                      @endif
                      @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                      <p class="leading-8 md:max-w-md xl:max-w-sm mb-6 text-(--b-heading)">{{ $data['extra_text_4'] }}</p>
                      @endif
                      @if ($elements['link_4'])
                      <div class="ml-auto">@include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn-secondary inline-block w-full md:w-auto text-center px-8 py-3 font-bold'])</div>
                      @endif
                    </div>
                </div>
                <div class="shrink-0 w-full p-3 snap-start">
                    <div class="max-w-lg mx-auto">
                      @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                      <h1 class="text-5xl lg:text-6xl font-heading mb-6 text-(--b-heading)">{{ $data['extra_text_5'] }}</h1>
                      @endif
                      @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                      <p class="leading-8 md:max-w-md xl:max-w-sm mb-6 text-(--b-heading)">{{ $data['extra_text_6'] }}</p>
                      @endif
                      @if ($elements['link_5'])
                      <div class="ml-auto">@include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'pb-btn-secondary inline-block w-full md:w-auto text-center px-8 py-3 font-bold'])</div>
                      @endif
                    </div>
                </div>
            </div>
        </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
