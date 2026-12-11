<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="text-center font-heading text-4xl text-(--b-heading) mb-16">{{ $data['title'] }}</h2>
    <div class="max-w-5xl mx-auto mb-28">
        <div class="overflow-hidden">
            <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['logos'] as $item)
                <div class="shrink-0 w-full snap-start">
                    <div class="flex flex-wrap justify-center xl:justify-between items-center -mx-4 -mb-16">
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo_2'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo_3'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo_4'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo_5'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo_6'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo_7'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo_8'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo_9'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        @include('page-builder.partials.image', ['image' => $item['logo_10'], 'class' => 'block mx-auto', 'placeholderClass' => 'block mx-auto h-8 w-28'])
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
