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
    </div>
  </div>
</div>
