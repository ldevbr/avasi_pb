<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap justify-center -m-4">
      @if ($elements['image'])
      <div class="w-full md:w-1/3 p-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full pb-media aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
      <div class="w-full md:flex-1 p-4">
        <div class="pb-card relative flex flex-col justify-center items-center p-8 h-full text-center bg-(--b-background) overflow-hidden">
          <div class="relative max-w-lg">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="pb-eyebrow inline-block mb-3 text-(--b-accent)">{{ $data['badge'] }}</span>
            @endif
            <h1 class="pb-display mb-6 text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="pb-lead mb-8 text-(--b-text)">{{ $data['subtitle'] }}</p>
            @endif
            <div class="flex flex-wrap justify-center -m-2">
              <div class="w-full md:w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full'])</div>
              @if ($elements['secondary_button'])
              <div class="w-full md:w-auto p-2">@include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full'])</div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
