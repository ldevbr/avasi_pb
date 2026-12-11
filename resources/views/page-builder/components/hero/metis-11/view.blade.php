<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-3">
      <div class="w-full lg:w-1/2 px-3">
        <div class="py-12">
          <div class="max-w-lg lg:max-w-md mx-auto lg:mx-0 mb-8 text-center lg:text-left">
            <h2 class="text-3xl md:text-4xl mb-4 font-bold font-heading text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-(--b-text) leading-relaxed">{{ $data['subtitle'] }}</p>
            @endif
          </div>
          <div class="text-center lg:text-left">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block sm:inline-block py-4 px-8 mb-4 sm:mb-0 sm:mr-3 text-xs text-center font-semibold leading-none'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary block sm:inline-block py-4 px-8 text-xs text-center font-semibold leading-none border'])
            @endif
          </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-3 lg:bg-(--b-surface) mb-12 lg:mb-0">
        <div class="flex items-center justify-center">
          @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'lg:max-w-lg w-full', 'placeholderClass' => 'lg:max-w-lg w-full aspect-[4/3]'])
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
