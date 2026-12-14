<div class="overflow-x-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="px-4 sm:p-10 bg-cover bg-no-repeat relative">
      @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
      <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
      <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
      @endif
      <div class="h-96 ml-auto max-w-xl relative">
        <div class="relative">
          <div class="relative z-10 max-w-xl md:-ml-8 py-8 text-center bg-(--b-background)">
            <h2 class="pb-title max-w-md mx-auto text-(--b-heading)">{{ $data['title'] }}</h2>
          </div>
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn absolute z-10 -bottom-1/2 right-0 transform translate-y-1/2 -mb-24 md:-mb-12'])
        </div>
      </div>
    </div>
  </div>
</div>
