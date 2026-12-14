<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-4xl mx-auto text-center">
      <h2 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead mb-6 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full md:w-auto border-transparent shadow-xs'])
    </div>
  </div>
</div>
