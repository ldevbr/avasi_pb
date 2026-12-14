<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-12 text-(--b-heading) text-center md:max-w-4xl mx-auto">{{ $data['title'] }}</h2>
    <div class="mb-16 md:max-w-max mx-auto">
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full shadow-2xl ease-in-out'])
    </div>
    @if ($elements['note'] && filled($data['note']))
    <p class="mb-9 text-(--b-heading) text-center">{{ $data['note'] }}</p>
    @endif
    @if ($elements['logos'] && filled($data['logos']))
    @foreach ($data['logos'] as $item)
    <div class="mb-3 flex flex-wrap justify-center items-center max-w-4xl mx-auto -m-2">
      <div class="w-full sm:w-auto py-3 sm:px-10">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
      </div>
      <div class="w-full sm:w-auto py-3 sm:px-10">
        @include('page-builder.partials.image', ['image' => $item['logo_2'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
      </div>
      <div class="w-full sm:w-auto py-3 sm:px-10">
        @include('page-builder.partials.image', ['image' => $item['logo_3'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
      </div>
    </div>
    @endforeach
    @endif
    </div>
</div>
