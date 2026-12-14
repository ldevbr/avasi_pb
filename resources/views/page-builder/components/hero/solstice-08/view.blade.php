<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap mt-6 -mx-4">
      <div class="w-full lg:w-1/2 p-4">
        <h1 class="pb-display mb-6 max-w-sm lg:max-w-md mt-14 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="pb-lead text-(--b-text) mb-10 max-w-lg">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex items-center gap-6 flex-wrap">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn shadow-sm'])
          <div class="pb-card border border-(--b-accent)/30 bg-(--b-background) px-3 py-2 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewbox="0 0 10 10" fill="none"><circle cx="5" cy="5" r="5" fill="currentColor"></circle></svg>
            @if ($elements['note'] && filled($data['note']))
            <p class="text-sm">{{ $data['note'] }}</p>
            @endif
          </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 p-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'lg:ml-auto w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
    </div>
  </div>
</div>
