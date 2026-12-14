<div class="p-5 sm:p-10 overflow-x-clip">
  <div class="relative px-4">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full object-cover rounded-3xl" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
    @endif
    <div class="relative flex flex-col justify-center items-center h-full">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-block justify-center text-center mb-7">{{ $data['badge'] }}</span>
      @endif
      <h1 class="pb-title text-center mb-12 md:max-w-4xl mx-auto text-(--b-heading)">{{ $data['title'] }}</h1>
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])
    </div>
  </div>
</div>
