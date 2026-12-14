<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="text-center md:max-w-4xl mx-auto">
      @if ($elements['image'])
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mb-8 mx-auto w-full aspect-[4/3] max-h-[40rem]'])
      @endif
      <h2 class="pb-title mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <h4 class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</h4>
      @endif
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <span class="text-sm inline-block text-(--b-heading)">{{ $data['extra_text'] }}</span>
      @endif
    </div>
  </div>
</div>
