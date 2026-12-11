<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center justify-between -mx-4">
      <div class="w-full lg:w-2/5 px-4 mb-6 lg:mb-0">
        <h2 class="max-w-md font-heading text-3xl sm:text-4xl text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <div class="w-full lg:w-auto px-4 mb-6 lg:mb-0">
        <p class="max-w-sm text-(--b-heading) leading-7">{{ $data['subtitle'] }}</p>
      </div>
      @endif
      <div class="w-full lg:w-auto px-4">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-full sm:w-auto py-4 px-6 text-center font-heading font-medium text-base border'])</div>
    </div>
  </div>
</div>
