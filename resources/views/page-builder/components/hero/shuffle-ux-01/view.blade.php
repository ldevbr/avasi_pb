<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4 lg:my-10">
      <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
        <h2 class="mb-8 text-4xl lg:text-5xl font-bold max-w-sm text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-6 text-lg text-(--b-text) leading-loose max-w-lg">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex flex-wrap">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-6 py-2 mr-4 text-sm font-bold leading-loose'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block px-6 py-2 text-sm font-bold leading-loose border'])
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'object-cover w-full rounded-xl', 'placeholderClass' => 'object-cover w-full rounded-xl aspect-[4/3]'])
      </div>
      @endif
      <span class="block mt-10 lg:mt-20 mx-auto w-16 h-16 p-5 rounded-full bg-(--b-surface) hover:bg-(--b-surface)">
        <svg class="mx-auto text-(--b-text)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
      </span>
    </div>
  </div>
</div>
