<div class="overflow-x-clip">
  <div class="px-8">
    <div class="border-b-2 border-(--b-text)/20">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <h4 class="text-(--b-heading) mb-1">{{ $data['subtitle'] }}</h4>
      @endif
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <p class="text-sm text-(--b-text)">{{ $data['extra_text'] }}</p>
      @endif
      <ul class="flex flex-wrap items-center mt-5 lg:mt-4 -mb-2">
        <li class="mb-2 mr-8">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary pb-btn-sm'])</li>
        @if ($elements['secondary_button'])
        <li class="mb-2 mr-8">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link inline-block py-1.5 px-4 rounded-lg'])</li>
        @endif
        @if ($elements['link'])
        <li class="mb-2 mr-8">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link inline-block py-1.5 px-4 rounded-lg'])</li>
        @endif
        @if ($elements['link_2'])
        <li class="mb-2 mr-8">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link inline-block py-1.5 px-4 rounded-lg'])</li>
        @endif
        @if ($elements['link_3'])
        <li class="mb-2">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-link inline-block py-1.5 px-4 rounded-lg'])</li>
        @endif
      </ul>
    </div>
  </div>
@include('page-builder.partials.nav-toggle', ['menu' => $elements['menu'] ? $data['menu'] : null, 'button' => $data['button'] ?? null, 'class' => ''])
</div>
