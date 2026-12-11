<div class="overflow-x-clip">
  <nav class="relative z-50">
    <div class="container px-4 mx-auto">
      <div class="flex items-center relative">
        @if ($elements['logo'] && ($logoUrl = $pb->image($data['logo'])))
        <img src="{{ $logoUrl }}" alt="{{ $data['logo']['alt'] ?: $data['brand'] }}" class="h-10">
        @else
        <span class="font-heading text-xl font-bold text-(--b-heading)">{{ $data['brand'] }}</span>
        @endif
        <div class="xl:hidden ml-auto">
        </div>
        <ul class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 hidden xl:flex lg:w-auto lg:space-x-12">
          <li class="group relative">
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-block text-sm text-(--b-heading) hover:text-(--b-accent) font-medium'])
            <div class="hidden group-hover:block absolute top-full left-0 min-w-max max-w-xs p-4 z-50">
              <div class="-mb-2 ml-8 w-4 h-4 rounded-xs bg-(--b-background) border-l border-t border-(--b-text)/20 transform rotate-45"></div>
              <div class="w-full max-w-xs bg-(--b-background) border border-(--b-text)/20 rounded-3xl pt-4 pb-4 px-4">
                @if ($elements['menu'])
                <div class="pb-3 mb-3 border-b border-(--b-text)/20">@foreach ($pb->menu($data['menu']) as $link)
@continue (! $link['show_desktop'])
<a href="{{ $link['href'] ?? '#' }}" class="block py-3 px-4 text-sm text-(--b-heading) hover:bg-(--b-accent)/10 rounded-lg" @if ($link['new_tab']) target="_blank" rel="noopener" @endif>{{ $link['label'] }}</a>
@endforeach</div>
                @endif
                <div class="pb-3 mb-3 border-b border-(--b-text)/20">
                  @if ($elements['secondary_button'])
                  @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'flex mb-2 items-center py-3 px-4 text-sm text-(--b-heading) hover:bg-(--b-accent)/10 rounded-lg'])
                  @endif
                  @if ($elements['link'])
                  @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'flex mb-2 items-center py-3 px-4 text-sm text-(--b-heading) hover:bg-(--b-accent)/10 rounded-lg'])
                  @endif
                  @if ($elements['link_2'])
                  @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'flex mb-2 items-center py-3 px-4 text-sm text-(--b-heading) hover:bg-(--b-accent)/10 rounded-lg'])
                  @endif
                </div>
                <div class="flex items-center pb-3 mb-3 border-b border-(--b-text)/20">
                  @if ($elements['link_3'])
                  @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'inline-block px-4 py-3 mr-6 text-sm font-semibold text-(--b-accent) hover:text-(--b-heading)'])
                  @endif
                  @if ($elements['link_4'])
                  @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'pb-btn-secondary inline-block py-3 px-4 text-sm font-semibold border'])
                  @endif</div>
                <div class="flex items-center">
                  @if ($elements['image'])
                  <div class="flex w-10 h-10 items-center justify-center bg-(--b-accent)/10 rounded-full">
                    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                  </div>
                  @endif
                  <div class="ml-3">
                    @if ($elements['note'] && filled($data['note']))
                    <span class="block text-xs text-(--b-text)">{{ $data['note'] }}</span>
                    @endif
                    @if ($elements['link_5'])
                    @include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'text-sm font-semibold text-(--b-heading) hover:text-(--b-accent)'])
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </li>
          @if ($elements['link_6'])
          <li>@include('page-builder.partials.button', ['button' => $data['link_6'], 'class' => 'inline-block text-sm text-(--b-heading) hover:text-(--b-accent) font-medium'])</li>
          @endif
          @if ($elements['link_7'])
          <li>@include('page-builder.partials.button', ['button' => $data['link_7'], 'class' => 'inline-block text-sm text-(--b-heading) hover:text-(--b-accent) font-medium'])</li>
          @endif
          @if ($elements['link_8'])
          <li>@include('page-builder.partials.button', ['button' => $data['link_8'], 'class' => 'inline-block text-sm text-(--b-heading) hover:text-(--b-accent) font-medium'])</li>
          @endif
        </ul>
        <div class="hidden xl:block ml-auto">
          <div class="flex items-center">
            @if ($elements['link_9'])
            @include('page-builder.partials.button', ['button' => $data['link_9'], 'class' => 'inline-block mr-9 text-sm font-semibold text-(--b-accent) hover:text-(--b-heading)'])
            @endif
            @if ($elements['link_10'])
            @include('page-builder.partials.button', ['button' => $data['link_10'], 'class' => 'pb-btn-secondary relative group inline-block py-3 px-4 text-sm font-semibold overflow-hidden'])
            @endif
          </div>
        </div>
      </div>
    </div>
  </nav>
</div>
