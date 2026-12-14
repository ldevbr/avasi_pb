<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="flex flex-wrap -m-3">
      <div class="w-full md:w-1/2 p-3">
        <div class="relative p-8 h-full overflow-hidden rounded-lg">
          <div class="relative z-10 flex flex-col justify-between h-full">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <div class="mb-24">
              <h3 class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</h3>
            </div>
            @endif
            <div class="block">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <p class="mb-6 text-(--b-heading)">{{ $data['extra_text'] }}</p>
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])
            </div>
          </div>
          @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
          <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full object-cover" aria-hidden="true">
          <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 p-3">
        <div class="pb-card flex flex-col justify-between p-8 h-full bg-(--b-heading) overflow-hidden text-(--b-background)">
          @if ($elements['note'] && filled($data['note']))
          <div class="mb-24">
            <h3 class="text-(--b-background)">{{ $data['note'] }}</h3>
          </div>
          @endif
          <div class="block">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p class="mb-6 text-(--b-background)">{{ $data['extra_text_2'] }}</p>
            @endif
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary text-(--b-background)'])
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
