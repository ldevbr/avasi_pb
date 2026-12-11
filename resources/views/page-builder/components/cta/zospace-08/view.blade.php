<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-3xl mx-auto text-center">
      @if ($elements['image'])
      <span class="inline-block mx-auto text-(--b-heading) text-xl font-bold">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-7', 'placeholderClass' => 'h-7 w-full'])
      </span>
      @endif
      <h2 class="my-8 text-6xl lg:text-7xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-14 text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-4 px-12 font-bold'])
    </div>
  </div>
</div>
