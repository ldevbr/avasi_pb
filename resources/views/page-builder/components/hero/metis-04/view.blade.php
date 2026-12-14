<div class="bg-no-repeat overflow-x-clip">
  <div class="pb-container">
    <div class="pt-12 text-center">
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
  @if ($elements['image'])
  <div class="pb-container relative mt-16 md:mt-8 mb-8">
    <div class="absolute">
      @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'pb-media w-full aspect-[4/3] max-h-[40rem]'])
    </div>
  </div>
  @endif
  @if ($elements['logos'] && filled($data['logos']))
  <div class="pb-container">
    <div class="flex flex-wrap items-center justify-center max-w-4xl mx-auto pt-8 pb-12">
      @foreach ($data['logos'] as $item)
      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-3 mb-8">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
      </div>
      @endforeach
      </div>
  </div>
  @endif
</div>
