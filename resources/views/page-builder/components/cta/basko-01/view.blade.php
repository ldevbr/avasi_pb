<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="overflow-hidden rounded-xl">
      <div class="flex flex-wrap">
        @if ($elements['image'])
        <div class="w-full md:w-1/2">
          <div class="relative h-full overflow-hidden">
            @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full h-full transform hover:scale-105 transition duration-500'])
          </div>
        </div>
        @endif
        <div class="flex-1 md:w-1/2">
          <div class="p-10 flex flex-col justify-between h-full bg-(--b-background)">
            <div class="mb-12">
              <h2 class="pb-title mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
            </div>
            <div>
              @if ($elements['note'] && filled($data['note']))
              <h3 class="mb-3 text-(--b-heading)">{{ $data['note'] }}</h3>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <p class="text-(--b-text)">{{ $data['extra_text'] }}</p>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
