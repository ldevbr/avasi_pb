<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-md mx-auto lg:max-w-none">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-3/5 mb-8 lg:mb-0 px-4">
          <div class="max-w-lg">
            <h3 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h3>
          </div>
        </div>
        <div class="w-full lg:w-2/5 px-4">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead max-w-md text-(--b-text) mb-8">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link relative group inline-block h-14 w-full sm:w-auto px-10 py-4 text-center transition duration-200 overflow-hidden'])
        </div>
      </div>
    </div>
  </div>
</div>
