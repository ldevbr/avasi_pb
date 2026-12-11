<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h4 class="text-center text-sm font-medium mb-12 text-(--b-heading)">{{ $data['title'] }}</h4>
    <div class="overflow-hidden">
        <div class="whitespace-nowrap flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
            @foreach ($data['logos'] as $item)
            <div class="inline-block w-full whitespace-normal snap-start shrink-0">
                <div class="flex flex-wrap items-center justify-center -mx-4 -mb-12">
                  <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-12">
                    <div>
                      @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                    </div>
                  </div>
                  <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-12">
                    <div>
                      @include('page-builder.partials.image', ['image' => $item['logo_2'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                    </div>
                  </div>
                  <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-12">
                    <div>
                      @include('page-builder.partials.image', ['image' => $item['logo_3'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                    </div>
                  </div>
                  <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-12">
                    <div>
                      @include('page-builder.partials.image', ['image' => $item['logo_4'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                    </div>
                  </div>
                  <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-12">
                    <div>
                      @include('page-builder.partials.image', ['image' => $item['logo_5'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                    </div>
                  </div>
                  <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-12">
                    <div>
                      @include('page-builder.partials.image', ['image' => $item['logo_6'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                    </div>
                  </div>
                </div>
            </div>
            @endforeach
            </div>
    </div>
    <div class="relative flex items-center h-2 w-20 mt-16 mx-auto bg-(--b-heading) rounded-full text-(--b-background)">
    </div>
  </div>
</div>
