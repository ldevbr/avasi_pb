<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full md:w-1/2 px-4 mb-14 md:mb-0">
        <div class="max-w-md">
          <h2 class="mb-4 text-3xl md:text-4xl font-heading font-bold text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-lg md:text-xl font-heading font-medium text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 px-4">
        <div class="flex flex-wrap items-center md:justify-end">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex items-center justify-center px-7 py-3 h-14 w-full md:w-auto mb-2 md:mb-0 md:mr-4 text-lg leading-7 font-medium border border-transparent shadow-xs'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-flex items-center justify-center px-7 py-3 h-14 w-full md:w-auto text-lg leading-7 font-medium border shadow-xs'])
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
