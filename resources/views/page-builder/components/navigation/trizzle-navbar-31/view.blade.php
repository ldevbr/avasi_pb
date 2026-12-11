<div class="overflow-x-clip">
  <div class="px-8">
    <div class="border-b-2 border-(--b-background)/20">
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <h4 class="text-2xl font-bold text-(--b-background) tracking-wide leading-6 mb-1">{{ $data['subtitle'] }}</h4>
      @endif
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <p class="text-xs leading-5 text-(--b-background)/70">{{ $data['extra_text'] }}</p>
      @endif
      <ul class="flex flex-wrap items-center mt-5 lg:mt-4 -mb-2">
        <li class="mb-2 mr-8">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block py-1.5 px-4 text-sm font-bold leading-6'])</li>
        @if ($elements['secondary_button'])
        <li class="mb-2 mr-8">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'inline-block py-1.5 px-4 text-sm text-(--b-background) font-bold leading-6 hover:bg-(--b-heading) rounded-lg'])</li>
        @endif
        @if ($elements['link'])
        <li class="mb-2 mr-8">@include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'inline-block py-1.5 px-4 text-sm text-(--b-background) font-bold leading-6 hover:bg-(--b-heading) rounded-lg'])</li>
        @endif
        @if ($elements['link_2'])
        <li class="mb-2 mr-8">@include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'inline-block py-1.5 px-4 text-sm text-(--b-background) font-bold leading-6 hover:bg-(--b-heading) rounded-lg'])</li>
        @endif
        @if ($elements['link_3'])
        <li class="mb-2">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'inline-block py-1.5 px-4 text-sm text-(--b-background) font-bold leading-6 hover:bg-(--b-heading) rounded-lg'])</li>
        @endif
      </ul>
    </div>
  </div>
</div>
