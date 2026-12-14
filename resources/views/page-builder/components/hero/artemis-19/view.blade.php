<div class="px-6 overflow-x-clip">
  <h2 class="pb-display mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
  <div class="flex flex-wrap text-sm text-center">
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full md:w-1/2 lg:w-auto mb-4 lg:mb-0'])
    @if ($elements['secondary_button'])
    @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link inline-block w-full md:w-1/2 lg:w-auto mb-4 lg:mb-0 px-4 pb-2 border-b-2 border-transparent'])
    @endif
    @if ($elements['link'])
    @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link inline-block w-full md:w-1/2 lg:w-auto mb-4 lg:mb-0 px-4 pb-2 border-b-2 border-transparent'])
    @endif
    @if ($elements['link_2'])
    @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link inline-block w-full md:w-1/2 lg:w-auto px-4 pb-2 border-b-2 border-transparent'])
    @endif
  </div>
</div>
