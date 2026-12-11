<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 container px-4 mx-auto">
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="mb-14 text-sm text-(--b-text) text-center font-semibold uppercase tracking-px">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap max-w-5xl mx-auto -m-3">
      @foreach ($data['logos'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 p-3">
        <div class="flex items-center justify-center py-8 px-9 h-full bg-(--b-background) rounded-3xl">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => '', 'placeholderClass' => 'h-8 w-28'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
