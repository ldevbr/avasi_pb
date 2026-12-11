<div class="overflow-hidden overflow-x-clip">
  <div class="overflow-hidden relative">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="container px-4 mx-auto relative">
      <div class="max-w-xl mx-auto text-center">
        <h2 class="font-heading mb-6 text-6xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="mb-8 text-xl text-(--b-heading) tracking-tight">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-5 py-4 font-semibold tracking-tight'])
      </div>
    </div>
  </div>
</div>
