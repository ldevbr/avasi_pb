<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full md:w-1/2 px-4 mb-14 md:mb-0">
        <div class="max-w-md">
          <h2 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 px-4">
        <div class="flex flex-wrap items-center md:justify-end">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full md:w-auto mb-2 md:mb-0 md:mr-4 border-transparent shadow-xs'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full md:w-auto shadow-xs'])
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
