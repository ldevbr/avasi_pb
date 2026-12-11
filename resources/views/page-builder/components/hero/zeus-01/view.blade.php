<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full md:w-1/2 px-4 mb-6 md:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="font-semibold text-xs text-(--b-accent)">{{ $data['badge'] }}</span>
        @endif
        <h2 class="mt-8 mb-6 lg:mb-12 text-4xl lg:text-5xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <div class="max-w-lg mb-6 lg:mb-12">
          <p class="text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
        </div>
        @endif
        <div class="flex flex-wrap">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block px-6 py-4 mb-3 mr-4 text-sm font-medium leading-normal'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block px-6 py-4 mb-3 text-sm font-medium leading-normal border'])
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="relative w-full md:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'relative w-full', 'placeholderClass' => 'relative w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
