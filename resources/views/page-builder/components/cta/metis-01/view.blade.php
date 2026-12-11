<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-lg mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block py-1 px-3 text-xs md:text-sm rounded-xl bg-(--b-accent)/10 text-(--b-accent) font-semibold">{{ $data['badge'] }}</span>
      @endif
      <h2 class="my-3 text-3xl md:text-4xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-(--b-text) leading-relaxed">{{ $data['subtitle'] }}</p>
      @endif
      <div class="mt-8">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block sm:inline-block py-4 px-8 mb-4 sm:mb-0 sm:mr-3 text-xs text-center font-semibold leading-none'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary block sm:inline-block py-4 px-8 text-xs text-center font-semibold leading-none border'])
        @endif
      </div>
    </div>
  </div>
</div>
