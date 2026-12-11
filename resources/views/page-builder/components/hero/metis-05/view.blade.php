<div class="bg-no-repeat overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="pt-12 pb-16 text-center">
      <div class="max-w-lg mx-auto mb-8">
        <h2 class="text-3xl md:text-4xl mb-4 font-bold font-heading text-(--b-heading)">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-text) leading-relaxed">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div>@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block sm:inline-block py-4 px-8 mb-4 sm:mb-0 sm:mr-3 text-xs text-center font-semibold leading-none'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary block sm:inline-block py-4 px-8 text-xs text-center font-semibold leading-none'])
        @endif
      </div>
    </div>
    @if ($elements['image'])
    <div class="relative max-w-6xl mx-auto">
      <div class="absolute">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'object-cover w-full h-full', 'placeholderClass' => 'object-cover w-full h-full'])
      </div>
    </div>
    @endif
    @if ($elements['logos'] && filled($data['logos']))
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap items-center justify-center max-w-4xl mx-auto pt-8 pb-12">
        @foreach ($data['logos'] as $item)
        <div class="w-1/2 md:w-1/3 lg:w-1/5 px-3 mb-8">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
        </div>
        @endforeach
        </div>
    </div>
    @endif
  </div>
</div>
