<div class="overflow-x-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="relative">
      <div class="relative text-center">
        <div class="inline-block px-4 relative mb-6">
          <h2 class="pb-title relative text-(--b-heading)">{{ $data['title'] }}</h2>
        </div>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead mb-12 text-(--b-heading) uppercase italic">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
      </div>
    </div>
  </div>
</div>
