<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="relative mb-48 lg:mb-64">
      <div class="max-w-2xl mb-16 mx-auto text-center">
        <h2 class="pb-display mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead mb-8 text-(--b-heading)">{{ $data['subtitle'] }}</p>
        @endif
        <div>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full lg:w-auto mb-3 lg:mb-0 lg:mr-3'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full lg:w-auto'])
          @endif
        </div>
      </div>
      @if ($elements['image'])
      <div class="relative max-w-3xl mx-auto">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'absolute top-0 left-0 mx-auto w-full h-64 lg:h-96 pb-media'])
      </div>
      @endif
    </div>
  </div>
</div>
