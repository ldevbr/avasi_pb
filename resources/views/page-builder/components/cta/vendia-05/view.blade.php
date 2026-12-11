<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-md mx-auto lg:max-w-none">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full lg:w-3/5 mb-8 lg:mb-0 px-4">
          <div class="max-w-lg">
            <h3 class="font-heading text-4xl sm:text-5xl font-bold text-(--b-heading)">{{ $data['title'] }}</h3>
          </div>
        </div>
        <div class="w-full lg:w-2/5 px-4">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="max-w-md text-(--b-text) mb-8">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'relative group inline-block h-14 w-full sm:w-auto px-10 py-4 text-center font-bold text-(--b-background) transition duration-200 overflow-hidden'])
        </div>
      </div>
    </div>
  </div>
</div>
