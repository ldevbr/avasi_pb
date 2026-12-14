<div class="relative p-5 sm:p-10 overflow-x-clip">
  <div class="rounded-4xl relative">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full mix-blend-screen rounded-3xl object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
    @endif
    <div class="pb-container relative">
      <div class="relative z-10 flex flex-col justify-center items-center h-full">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow inline-block text-center mb-6">{{ $data['badge'] }}</span>
        @endif
        <h1 class="pb-title mb-16 text-center max-w-sm md:max-w-xl xl:max-w-2xl mx-auto text-(--b-heading)">{{ $data['title'] }}</h1>
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])
      </div>
    </div>
  </div>
</div>
