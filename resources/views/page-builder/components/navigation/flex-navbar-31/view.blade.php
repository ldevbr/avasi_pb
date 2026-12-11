<div class="overflow-x-clip">
  <div class="flex flex-wrap items-center justify-between px-8 pb-5 -mx-2">
    <div class="w-full md:w-1/2 px-2 mb-4 md:mb-0">
      <div class="flex flex-wrap items-end">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="w-auto mr-3">
          <h2 class="text-lg font-semibold text-(--b-heading)">{{ $data['subtitle'] }}</h2>
        </div>
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <div class="relative bottom-px pb-px w-auto">
          <p class="text-xs font-medium text-(--b-text)">{{ $data['extra_text'] }}</p>
        </div>
        @endif
      </div>
    </div>
    <div class="w-full md:w-1/2 px-2">
      <div class="flex flex-wrap justify-end -m-2">
        <div class="w-full md:w-auto p-2">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full px-4 py-2 text-sm font-medium border'])
        </div>
        @if ($elements['secondary_button'])
        <div class="w-full md:w-auto p-2">
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn w-full px-4 py-2 text-sm font-medium border'])
        </div>
        @endif
      </div>
    </div>
  </div>
  <div class="border-b border-(--b-text)/20"></div>
</div>
