<div class="overflow-x-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="relative overflow-hidden">
      <div class="relative flex flex-wrap items-center">
        <div class="w-full md:w-4/6 p-10 lg:pl-40">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="pb-eyebrow text-(--b-heading)">{{ $data['badge'] }}</span>
          @endif
          <h2 class="pb-title mt-4 mb-14 text-(--b-heading)">{{ $data['title'] }}</h2>
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn'])
        </div>
        @if ($elements['image'])
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'relative ml-auto w-full md:w-2/6 h-96'])
        @endif
      </div>
    </div>
  </div>
</div>
