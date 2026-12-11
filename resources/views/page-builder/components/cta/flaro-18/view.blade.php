<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="mb-12 text-6xl md:text-8xl xl:text-9xl text-(--b-heading) text-center font-bold font-heading tracking-px-n leading-none md:max-w-4xl mx-auto">{{ $data['title'] }}</h2>
    <div class="mb-16 md:max-w-max mx-auto">
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary py-4 px-6 w-full font-medium shadow-2xl ease-in-out'])
    </div>
    @if ($elements['note'] && filled($data['note']))
    <p class="mb-9 text-(--b-text) text-center font-medium leading-relaxed">{{ $data['note'] }}</p>
    @endif
    @if ($elements['logos'] && filled($data['logos']))
    @foreach ($data['logos'] as $item)
    <div class="mb-3 flex flex-wrap justify-center items-center max-w-4xl mx-auto -m-2">
      <div class="w-full sm:w-auto py-3 ms:py-0 sm:px-10">
        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
      </div>
      <div class="w-full sm:w-auto py-3 ms:py-0 sm:px-10">
        @include('page-builder.partials.image', ['image' => $item['logo_2'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
      </div>
      <div class="w-full sm:w-auto py-3 ms:py-0 sm:px-10">
        @include('page-builder.partials.image', ['image' => $item['logo_3'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
      </div>
    </div>
    @endforeach
    @endif
    </div>
</div>
