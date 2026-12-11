<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full lg:w-1/2 p-4">
        <div class="flex items-center flex-wrap gap-4 mb-10">
          <svg xmlns="http://www.w3.org/2000/svg" width="52" height="26" viewbox="0 0 52 26" fill="none">
            <path d="M2 26C1.99983 22.8482 2.62048 19.7273 3.8265 16.8154C5.03252 13.9035 6.80029 11.2577 9.02887 9.02906C11.2575 6.80042 13.9032 5.0326 16.815 3.82654C19.7268 2.62049 22.8477 1.99983 25.9994 2C39.2544 2 50 12.7446 50 26" stroke="currentColor" stroke-width="3" stroke-miterlimit="10"></path>
            <path d="M7.41943 26.0001C7.41943 21.0564 9.37703 16.3152 12.8616 12.8195C16.3461 9.32374 21.0722 7.35986 26.0001 7.35986C30.928 7.35986 35.654 9.32374 39.1386 12.8195C42.6231 16.3152 44.5807 21.0564 44.5807 26.0001" stroke="currentColor" stroke-width="3" stroke-miterlimit="10"></path>
            <path d="M12.6006 26.0001C12.6006 22.4463 14.0123 19.0381 16.5252 16.5252C19.0381 14.0123 22.4463 12.6006 26.0001 12.6006C29.5539 12.6006 32.9621 14.0123 35.475 16.5252C37.9879 19.0381 39.3996 22.4463 39.3996 26.0001" stroke="currentColor" stroke-width="3" stroke-miterlimit="10"></path>
          </svg>
          @if ($elements['badge'] && filled($data['badge']))
          <p class="text-(--b-heading) text-lg font-medium">{{ $data['badge'] }}</p>
          @endif
        </div>
        @if ($elements['images'] && filled($data['images']))
        <div class="bg-(--b-heading) rounded-2xl border border-(--b-background)/20 flex flex-col p-2 lg:max-w-md text-(--b-background)">
          @foreach ($data['images'] as $item)
          <div class="bg-(--b-accent)/10 rounded-xl px-6 pt-4 mr-auto mb-2">
            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
          </div>
          @endforeach
          </div>
        @endif
      </div>
      <div class="w-full lg:w-1/2 p-4">
        <h1 class="text-(--b-heading) text-4xl lg:text-5xl mb-6 font-bold font-heading max-w-xs lg:max-w-sm">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-(--b-heading) mb-10 max-w-sm">{{ $data['subtitle'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full sm:w-auto text-center h-16 inline-flex items-center justify-center py-5 px-8 border shadow-sm font-bold font-heading'])
      </div>
    </div>
  </div>
</div>
