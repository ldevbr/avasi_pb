<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center justify-center">
      @if ($elements['image'])
      <div class="w-auto bg-(--b-background) mb-10 lg:mb-0 lg:mr-8 py-8 px-10 rounded-sm">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-16', 'placeholderClass' => 'h-16 w-full'])
      </div>
      @endif
      <div class="w-full lg:w-auto mb-10 lg:mb-0 text-center lg:text-left">
        <h2 class="max-w-xl mx-auto lg:mx-0 mb-2 text-4xl lg:text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="max-w-xl mx-auto lg:mx-0 text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="w-full lg:w-auto lg:ml-auto text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block py-2 px-6 font-bold leading-loose'])</div>
    </div>
  </div>
</div>
