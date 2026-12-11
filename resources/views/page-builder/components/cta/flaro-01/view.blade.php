<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="text-center max-w-lg mx-auto">
      <h2 class="mb-5 text-6xl md:text-7xl font-bold font-heading text-center tracking-px-n leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-7 text-lg text-(--b-text) font-medium">{{ $data['subtitle'] }}</p>
      @endif
      <div class="mb-11 md:inline-block">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn py-4 px-6 w-full font-semibold border shadow-2xl ease-in-out'])
      </div>
      <div class="flex flex-wrap items-center justify-center -m-1">
        <div class="w-auto p-1">
          <div class="flex flex-wrap">
            <div class="w-auto">
            </div>
            <div class="w-auto -ml-3">
            </div>
            <div class="w-auto -ml-3">
            </div>
          </div>
        </div>
        @if ($elements['note'] && filled($data['note']))
        <div class="w-auto p-1">
          <p class="text-(--b-text) font-medium">{{ $data['note'] }}</p>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
