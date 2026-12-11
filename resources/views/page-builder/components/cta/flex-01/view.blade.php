<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-4xl mx-auto text-center">
      <h2 class="mb-4 text-3xl md:text-4xl font-heading font-bold text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-6 text-lg md:text-xl font-heading font-medium text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-3 px-7 w-full md:w-auto text-lg leading-7 font-medium text-center border border-transparent shadow-xs'])
    </div>
  </div>
</div>
