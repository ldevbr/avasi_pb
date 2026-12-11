<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="relative py-16 pb-20 sm:pb-40 md:pb-72 px-2 sm:px-8 bg-(--b-background) rounded-3xl overflow-hidden">
      <div class="relative max-w-lg lg:max-w-3xl mb-14 mx-auto text-center">
        <div class="max-w-lg md:max-w-2xl px-4 mx-auto">
          <h1 class="font-heading tracking-tight text-4xl sm:text-5xl lg:text-6xl font-bold text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="max-w-lg mx-auto text-lg text-(--b-text) mb-10">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary group relative flex sm:inline-flex items-center justify-center h-12 px-5 text-center text-base font-bold'])
        </div>
      </div>
    </div>
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'relative block mx-auto px-12 lg:px-8 -mt-20 sm:-mt-40 md:-mt-64 w-full', 'placeholderClass' => 'relative block mx-auto px-12 lg:px-8 -mt-20 sm:-mt-40 md:-mt-64 w-full aspect-[4/3]'])
    @endif
  </div>
</div>
