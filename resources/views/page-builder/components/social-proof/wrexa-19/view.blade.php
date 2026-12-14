<div class="overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title text-center text-(--b-heading) mb-16">{{ $data['title'] }}</h2>
    <div class="pb-container mb-28">
        <div class="overflow-hidden">
            <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['logos'] as $item)
                <div class="shrink-0 w-full snap-start">
                    <div class="flex flex-wrap justify-center xl:justify-between items-center -mx-4 -mb-16">
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo_2'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo_3'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo_4'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo_5'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo_6'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo_7'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo_8'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo_9'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo_10'], 'role' => 'logo', 'frame' => 'block mx-auto h-10 w-32'])
                      </div>
                    </div>
                </div>
                @endforeach
                </div>
        </div>
    </div>
    <div class="text-center">
    </div>
  </div>
</div>
