<div class="overflow-x-clip">
  <div class="relative px-6 lg:px-16">
    <nav class="relative">
      <div class="flex items-center">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-6">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <div class="lg:hidden ml-auto">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'flex items-center p-3 text-(--b-background) hover:text-(--b-accent)'])
        </div>
        <ul class="hidden lg:flex lg:w-auto lg:space-x-12">
          @if ($elements['secondary_button'])
          <li>
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn relative inline-block font-bold text-transparent bg-clip-text'])
          </li>
          @endif
          @if ($elements['link'])
          <li>
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'relative group inline-block text-(--b-background) hover:text-(--b-accent) font-medium'])
          </li>
          @endif
          @if ($elements['link_2'])
          <li>
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'relative group inline-block text-(--b-background) hover:text-(--b-accent) font-medium'])
          </li>
          @endif
          @if ($elements['link_3'])
          <li>
            @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'relative group inline-block text-(--b-background) hover:text-(--b-accent) font-medium'])
          </li>
          @endif
        </ul>
        <div class="hidden lg:inline-flex items-center ml-auto">
          <span class="inline-block mr-6 text-(--b-background) hover:text-(--b-accent)">
            <svg width="19" height="19" viewbox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.375 17.375L12.125 12.125M13.875 7.75C13.875 11.1327 11.1327 13.875 7.75 13.875C4.36726 13.875 1.625 11.1327 1.625 7.75C1.625 4.36726 4.36726 1.625 7.75 1.625C11.1327 1.625 13.875 4.36726 13.875 7.75Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          @if ($elements['note'] && filled($data['note']))
          <span class="relative group inline-flex items-center w-full h-12 px-10 py-3 text-center font-bold text-(--b-background)/70 transition duration-200 overflow-hidden">
            <div class="relative flex items-center justify-center">{{ $data['note'] }}</div>
          </span>
          @endif
        </div>
      </div>
      <div class="hidden absolute top-0 left-0 mt-24 w-full z-50">
        <div class="pt-10 px-24 pb-12 bg-(--b-heading) text-(--b-background)">
          <div class="flex flex-wrap -mx-4">
            <div class="w-1/4 px-4">
              <div>
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <span class="inline-block font-bold text-transparent bg-clip-text bg-linear-to-r from-(--b-accent) via-(--b-accent) to-(--b-accent) group-hover:via-(--b-accent) mb-8">{{ $data['extra_text'] }}</span>
                @endif
                @if ($elements['menu'])
                <ul class="list-unstyled mb-0">
                  @foreach ($pb->menu($data['menu']) as $link)
                  @continue (! $link['show_desktop'])
                  <li class="mb-4"><a href="{{ $link['href'] ?? '#' }}" class="inline-block font-medium text-(--b-text) hover:text-(--b-background)" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a></li>
                  @endforeach
                  </ul>
                @endif
              </div>
            </div>
            <div class="w-1/4 px-4">
              <div>
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <span class="inline-block font-bold text-transparent bg-clip-text bg-linear-to-r from-(--b-accent) via-(--b-accent) to-(--b-accent) group-hover:via-(--b-accent) mb-8">{{ $data['extra_text_2'] }}</span>
                @endif
                <ul class="list-unstyled mb-0">
                  @if ($elements['link_4'])
                  <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'inline-block font-medium text-(--b-text) hover:text-(--b-background)'])</li>
                  @endif
                  @if ($elements['link_5'])
                  <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'inline-block font-medium text-(--b-text) hover:text-(--b-background)'])</li>
                  @endif
                  @if ($elements['link_6'])
                  <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_6'], 'class' => 'inline-block font-medium text-(--b-text) hover:text-(--b-background)'])</li>
                  @endif
                  @if ($elements['link_7'])
                  <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_7'], 'class' => 'inline-block font-medium text-(--b-text) hover:text-(--b-background)'])</li>
                  @endif
                  @if ($elements['link_8'])
                  <li>@include('page-builder.partials.button', ['button' => $data['link_8'], 'class' => 'inline-block font-medium text-(--b-text) hover:text-(--b-background)'])</li>
                  @endif
                </ul>
              </div>
            </div>
            <div class="w-1/4 px-4">
              <div>
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <span class="inline-block font-bold text-transparent bg-clip-text bg-linear-to-r from-(--b-accent) via-(--b-accent) to-(--b-accent) group-hover:via-(--b-accent) mb-8">{{ $data['extra_text_3'] }}</span>
                @endif
                <ul class="list-unstyled mb-0">
                  @if ($elements['link_9'])
                  <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_9'], 'class' => 'inline-block font-medium text-(--b-text) hover:text-(--b-background)'])</li>
                  @endif
                  @if ($elements['link_10'])
                  <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_10'], 'class' => 'inline-block font-medium text-(--b-text) hover:text-(--b-background)'])</li>
                  @endif
                  @if ($elements['link_11'])
                  <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_11'], 'class' => 'inline-block font-medium text-(--b-text) hover:text-(--b-background)'])</li>
                  @endif
                  @if ($elements['link_12'])
                  <li>@include('page-builder.partials.button', ['button' => $data['link_12'], 'class' => 'inline-block font-medium text-(--b-text) hover:text-(--b-background)'])</li>
                  @endif
                </ul>
              </div>
            </div>
            <div class="w-1/4 px-4">
              <div>
                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                <span class="inline-block font-bold text-transparent bg-clip-text bg-linear-to-r from-(--b-accent) via-(--b-accent) to-(--b-accent) group-hover:via-(--b-accent) mb-8">{{ $data['extra_text_4'] }}</span>
                @endif
                <ul class="list-unstyled mb-0">
                  @if ($elements['link_13'])
                  <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_13'], 'class' => 'inline-block font-medium text-(--b-text) hover:text-(--b-background)'])</li>
                  @endif
                  @if ($elements['link_14'])
                  <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_14'], 'class' => 'inline-block font-medium text-(--b-text) hover:text-(--b-background)'])</li>
                  @endif
                  @if ($elements['link_15'])
                  <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_15'], 'class' => 'inline-block font-medium text-(--b-text) hover:text-(--b-background)'])</li>
                  @endif
                  @if ($elements['link_16'])
                  <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_16'], 'class' => 'inline-block font-medium text-(--b-text) hover:text-(--b-background)'])</li>
                  @endif
                  @if ($elements['link_17'])
                  <li class="mb-4">@include('page-builder.partials.button', ['button' => $data['link_17'], 'class' => 'inline-block font-medium text-(--b-text) hover:text-(--b-background)'])</li>
                  @endif
                  @if ($elements['link_18'])
                  <li>@include('page-builder.partials.button', ['button' => $data['link_18'], 'class' => 'inline-block font-medium text-(--b-text) hover:text-(--b-background)'])</li>
                  @endif
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </nav>
  </div>
</div>
