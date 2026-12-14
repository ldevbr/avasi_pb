<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap items-center justify-center">
      @if ($elements['image'])
      <div class="pb-card w-auto bg-(--b-background) mb-10 lg:mb-0 lg:mr-8 py-8 px-10">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'h-16 w-full'])
      </div>
      @endif
      <div class="w-full lg:w-auto mb-10 lg:mb-0 text-center lg:text-left">
        <h2 class="pb-title max-w-xl mx-auto lg:mx-0 mb-2 text-(--b-heading)">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead max-w-xl mx-auto lg:mx-0 text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="w-full lg:w-auto lg:ml-auto text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])</div>
    </div>
  </div>
</div>
