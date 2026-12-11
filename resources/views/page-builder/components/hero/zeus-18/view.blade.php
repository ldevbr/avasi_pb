<div class="relative overflow-x-clip">
  <div class="relative container px-4 mb-20 mx-auto text-center">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="text-(--b-accent) font-semibold">{{ $data['badge'] }}</span>
    @endif
    <h2 class="mt-8 mb-8 lg:mb-12 text-(--b-heading) text-4xl lg:text-6xl font-semibold font-heading">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="max-w-3xl mx-auto mb-8 lg:mb-12 text-(--b-heading) text-xl opacity-50">{{ $data['subtitle'] }}</p>
    @endif
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full md:w-auto mb-2 md:mb-0 px-8 py-4 mr-2 text-sm font-medium leading-normal'])
    @if ($elements['secondary_button'])
    @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-block w-full md:w-auto px-8 py-4 mr-4 text-sm font-medium leading-normal'])
    @endif
  </div>
</div>
