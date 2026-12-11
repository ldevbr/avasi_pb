<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4">
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'clip-path-right-top w-full', 'placeholderClass' => 'clip-path-right-top w-full aspect-[4/3]'])
      </div>
      @endif
      <div class="w-full lg:w-1/2 px-4">
        <div class="lg:pl-10 max-w-lg">
          <h2 class="mb-8 text-4xl font-bold text-(--b-accent)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
