<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap md:flex-nowrap items-center justify-center -mx-4">
      <div class="w-auto px-4 order-first">
      </div>
      <div class="w-full md:w-2/3 lg:w-auto px-4">
        <div class="overflow-hidden">
            <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['logos'] as $item)
                <div class="shrink-0 w-full p-3 snap-start">
                    <div class="flex flex-wrap -mx-4">
                      <div class="w-full sm:w-1/2 xl:w-64 px-4">
                        <div class="relative h-64 w-full flex items-center justify-center">
                          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'h-6 w-32'])
                        </div>
                      </div>
                      <div class="w-full sm:w-1/2 xl:w-64 px-4">
                        <div class="relative h-64 w-full flex items-center justify-center">
                          @include('page-builder.partials.image', ['image' => $item['logo_2'], 'role' => 'logo', 'frame' => 'h-6 w-32'])
                        </div>
                      </div>
                      <div class="w-full sm:w-1/2 xl:w-64 px-4">
                        <div class="relative h-64 w-full flex items-center justify-center">
                          @include('page-builder.partials.image', ['image' => $item['logo_3'], 'role' => 'logo', 'frame' => 'h-6 w-32'])
                        </div>
                      </div>
                      <div class="w-full sm:w-1/2 xl:w-64 px-4">
                        <div class="relative h-64 w-full flex items-center justify-center">
                          @include('page-builder.partials.image', ['image' => $item['logo_4'], 'role' => 'logo', 'frame' => 'h-6 w-32'])
                        </div>
                      </div>
                    </div>
                </div>
                @endforeach
                </div>
        </div>
      </div>
      <div class="w-auto px-4 order-first md:order-last">
      </div>
    </div>
  </div>
</div>
