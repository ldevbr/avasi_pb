<div class="px-6 overflow-x-clip">
  <h2 class="mb-4 text-2xl font-bold text-(--b-heading)">{{ $data['title'] }}</h2>
  <div class="flex flex-wrap text-sm text-center">
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-full md:w-1/2 lg:w-auto mb-4 lg:mb-0 px-4 pb-2 border-b-2'])
    @if ($elements['secondary_button'])
    @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block w-full md:w-1/2 lg:w-auto mb-4 lg:mb-0 px-4 pb-2 text-(--b-text) border-b-2 border-transparent hover:border-(--b-text)/20'])
    @endif
    @if ($elements['link'])
    @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block w-full md:w-1/2 lg:w-auto mb-4 lg:mb-0 px-4 pb-2 text-(--b-text) border-b-2 border-transparent hover:border-(--b-text)/20'])
    @endif
    @if ($elements['link_2'])
    @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-block w-full md:w-1/2 lg:w-auto px-4 pb-2 text-(--b-text) border-b-2 border-transparent hover:border-(--b-text)/20'])
    @endif
  </div>
</div>
