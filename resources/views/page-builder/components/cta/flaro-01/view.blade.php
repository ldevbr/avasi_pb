<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="text-center max-w-lg mx-auto">
      <h2 class="pb-title mb-5 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead mb-7 text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
      <div class="mb-11 md:inline-block">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full shadow-2xl ease-in-out'])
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
          <p class="text-(--b-text)">{{ $data['note'] }}</p>
        </div>
        @endif
      </div>
    </div>
  </div>
</div>
