<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center justify-between -mx-4">
      <div class="w-full lg:w-2/5 px-4 mb-6 lg:mb-0">
        <h2 class="pb-title max-w-md text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full lg:w-auto px-4 mb-6 lg:mb-0">
        <p class="pb-lead max-w-sm text-(--b-heading)">{{ $data['subtitle'] }}</p>
      </div>
      @endif
      <div class="w-full lg:w-auto px-4">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full sm:w-auto'])</div>
    </div>
  </div>
</div>
