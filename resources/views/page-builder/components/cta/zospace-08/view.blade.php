<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-3xl mx-auto text-center">
      @if ($elements['image'])
      <span class="inline-block mx-auto text-(--b-heading) text-xl font-bold">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'h-7 w-full'])
      </span>
      @endif
      <h2 class="pb-title my-8 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead mb-14 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
    </div>
  </div>
</div>
