<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-4xl mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow text-(--b-heading)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="pb-title my-8 mb-20 text-(--b-heading)">{{ $data['title'] }}</h2>
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
    </div>
  </div>
</div>
