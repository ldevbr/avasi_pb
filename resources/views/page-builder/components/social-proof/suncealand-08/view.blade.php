<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h4 class="text-center text-sm font-medium mb-12 text-(--b-heading)">{{ $data['title'] }}</h4>
    <div class="relative">
      <div class="max-w-6xl md:px-10 mx-auto">
        <div class="overflow-hidden">
            <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['logos'] as $item)
                <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                    <div class="flex flex-wrap items-center justify-center -mx-4">
                      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-4 mb-8 lg:mb-0">
                        <div class="opacity-40">
                          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                        </div>
                      </div>
                      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-4 mb-8 lg:mb-0">
                        <div class="opacity-40">
                          @include('page-builder.partials.image', ['image' => $item['logo_2'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                        </div>
                      </div>
                      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-4 mb-8 lg:mb-0">
                        <div class="opacity-40">
                          @include('page-builder.partials.image', ['image' => $item['logo_3'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                        </div>
                      </div>
                      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-4 mb-8 md:mb-0">
                        <div class="opacity-40">
                          @include('page-builder.partials.image', ['image' => $item['logo_4'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                        </div>
                      </div>
                      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-4">
                        <div class="opacity-40">
                          @include('page-builder.partials.image', ['image' => $item['logo_5'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                        </div>
                      </div>
                    </div>
                </div>
                @endforeach
                </div>
        </div>
      </div>
      <div class="md:hidden text-center mt-12">
      </div>
    </div>
  </div>
</div>
