<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="relative flex flex-wrap items-center -mx-4">
      <div class="relative w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
        <div class="relative lg:pl-10 max-w-lg">
          <h2 class="mb-8 text-4xl font-bold text-(--b-accent)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'clip-path-left-top w-full', 'placeholderClass' => 'clip-path-left-top w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
