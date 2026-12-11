<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap mt-6 -mx-4">
      <div class="w-full lg:w-1/2 p-4">
        <h1 class="text-5xl lg:text-7xl text-(--b-heading) font-semibold mb-6 max-w-sm lg:max-w-md mt-14">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-heading) text-lg mb-10 max-w-lg">{{ $data['subtitle'] }}</p>
        @endif
        <div class="flex items-center gap-6 flex-wrap">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary h-16 inline-flex items-center justify-center py-4 px-6 border shadow-sm text-sm font-semibold'])
          <div class="border border-(--b-accent)/30 bg-(--b-accent)/30 rounded-lg shadow-md px-3 py-2 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewbox="0 0 10 10" fill="none"><circle cx="5" cy="5" r="5" fill="currentColor"></circle></svg>
            @if ($elements['note'] && filled($data['note']))
            <p class="text-xs text-(--b-heading)">{{ $data['note'] }}</p>
            @endif
          </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 p-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'lg:ml-auto w-full', 'placeholderClass' => 'lg:ml-auto w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
