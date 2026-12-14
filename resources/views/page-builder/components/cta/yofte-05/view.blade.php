<div class="relative overflow-x-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="flex flex-wrap">
      <div class="w-full lg:w-2/5">
        <div class="max-w-sm">
          <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn mb-12 lg:mb-0'])
        </div>
      </div>
      @if ($elements['images'] && filled($data['images']))
      <div class="w-full lg:w-3/5 bg-(--b-accent)/30">
        <div class="flex relative">
          @foreach ($data['images'] as $item)
          @include('page-builder.partials.image', ['image' => $item['image'], 'role' => 'photo', 'frame' => 'w-1/2 lg:w-80 h-96'])
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
