<div class="overflow-x-clip">
  <div class="px-8">
    <div class="border-b-2 border-(--b-background)/20">
      <div class="flex flex-wrap justify-between -mx-4">
        <div class="w-full lg:w-auto px-4 mb-5 lg:mb-0">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h4 class="text-2xl font-bold text-(--b-background) tracking-wide leading-6 mb-1">{{ $data['subtitle'] }}</h4>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="text-xs leading-5 text-(--b-background)/70">{{ $data['extra_text'] }}</p>
          @endif
        </div>
        <div class="w-full lg:w-auto px-4">
          <div class="flex flex-wrap items-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'inline-flex h-9 py-1 px-4 mb-2 mr-4 items-center text-center text-sm font-bold text-(--b-background) hover:bg-(--b-heading) transition duration-200 rounded-lg'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-flex h-9 py-1 px-4 mb-2 mr-4 items-center text-center text-sm font-bold'])
            @endif
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn inline-flex h-9 py-1 px-4 mb-2 mr-4 items-center text-center text-sm font-bold'])
            @endif
            @if ($elements['link_2'])
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn inline-flex h-9 py-1 px-4 mb-2 items-center text-center text-sm font-bold'])
            @endif
          </div>
        </div>
      </div>
      <ul class="flex flex-wrap items-center mt-5 lg:mt-4 -mb-2">
        @if ($elements['link_3'])
        <li class="mb-2 mr-8">@include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn-secondary inline-block py-1.5 px-4 text-sm font-bold leading-6'])</li>
        @endif
        @if ($elements['link_4'])
        <li class="mb-2 mr-8">@include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'inline-block py-1.5 px-4 text-sm text-(--b-background) font-bold leading-6 hover:bg-(--b-heading) rounded-lg'])</li>
        @endif
        @if ($elements['link_5'])
        <li class="mb-2 mr-8">@include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'inline-block py-1.5 px-4 text-sm text-(--b-background) font-bold leading-6 hover:bg-(--b-heading) rounded-lg'])</li>
        @endif
        @if ($elements['link_6'])
        <li class="mb-2 mr-8">@include('page-builder.partials.button', ['button' => $data['link_6'], 'class' => 'inline-block py-1.5 px-4 text-sm text-(--b-background) font-bold leading-6 hover:bg-(--b-heading) rounded-lg'])</li>
        @endif
        @if ($elements['link_7'])
        <li class="mb-2">@include('page-builder.partials.button', ['button' => $data['link_7'], 'class' => 'inline-block py-1.5 px-4 text-sm text-(--b-background) font-bold leading-6 hover:bg-(--b-heading) rounded-lg'])</li>
        @endif
      </ul>
    </div>
  </div>
</div>
