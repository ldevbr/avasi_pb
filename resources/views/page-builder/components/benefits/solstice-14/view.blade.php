<div class="overflow-x-clip">
  <div class="pb-container">
    @if ($elements['badge'] && filled($data['badge']))
    <p class="pb-eyebrow text-center text-(--b-accent) mb-4">{{ $data['badge'] }}</p>
    @endif
    <h1 class="pb-title text-center text-(--b-heading) mb-24">{{ $data['title'] }}</h1>
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 p-4">
        <div class="flex flex-col justify-center items-stretch sm:items-start h-full">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h2 class="pb-lead text-(--b-heading) mb-6 max-w-sm">{{ $data['subtitle'] }}</h2>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="text-(--b-accent) mb-10 max-w-lg">{{ $data['extra_text'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full sm:w-auto shadow-sm'])
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 p-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'lg:ml-auto w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
    </div>
  </div>
</div>
