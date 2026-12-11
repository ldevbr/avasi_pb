<div class="relative overflow-x-clip">
  <div class="relative container px-4 mx-auto text-center">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="text-(--b-accent) font-semibold">{{ $data['badge'] }}</span>
    @endif
    <h2 class="mt-8 mb-8 lg:mb-12 text-4xl lg:text-6xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="max-w-3xl mx-auto mb-8 lg:mb-12 text-xl text-(--b-text)">{{ $data['subtitle'] }}</p>
    @endif
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full md:w-auto mb-2 md:mb-0 px-8 py-4 mr-4 text-sm font-medium leading-normal'])
  </div>
</div>
