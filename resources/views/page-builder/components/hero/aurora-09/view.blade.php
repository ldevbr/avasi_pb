<div class="relative overflow-x-clip">
  <div class="pb-container">
    <div class="pb-card relative py-16 pb-20 sm:pb-40 md:pb-72 px-2 sm:px-8 bg-(--b-heading)/10 overflow-hidden">
      <div class="relative max-w-lg lg:max-w-3xl mb-14 mx-auto text-center">
        <div class="max-w-md md:max-w-2xl px-4 mx-auto">
          <h1 class="pb-display text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead max-w-lg mx-auto text-(--b-heading)/70 mb-10">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary group relative sm:inline-flex'])
        </div>
      </div>
    </div>
    @if ($elements['image'])
    @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'relative block mx-auto px-12 lg:px-8 -mt-20 sm:-mt-40 md:-mt-64 w-full aspect-[4/3] max-h-[40rem]'])
    @endif
  </div>
</div>
