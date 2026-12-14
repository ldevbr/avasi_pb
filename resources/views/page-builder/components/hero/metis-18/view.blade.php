<div class="overflow-x-clip">
  <div class="md:pb-20 bg-top bg-cover bg-no-repeat relative">
    @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
    <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
    <div class="absolute inset-0 bg-(--b-background)/60" aria-hidden="true"></div>
    @endif
    <div class="pb-container relative">
      <div class="py-12 text-center">
        <div class="max-w-lg mx-auto mb-8">
          <h2 class="pb-display mb-4 text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        <div>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn sm:inline-block mb-4 sm:mb-0 sm:mr-3'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary sm:inline-block'])
          @endif
        </div>
      </div>
    </div>
  </div>
  @if ($elements['logos'] && filled($data['logos']))
  <div class="pb-container">
    <div class="flex flex-wrap items-center justify-center max-w-4xl mx-auto pt-12 pb-4">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-3 mb-8">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
      </div>
      @endforeach
      </div>
  </div>
  @endif
</div>
