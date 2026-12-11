<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-xl mx-auto mb-20 text-center">
      <h2 class="text-4xl md:text-5xl font-heading mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="leading-8">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="relative">
        <div class="relative z-10 hidden lg:block lg:absolute top-1/2 transform -translate-y-1/2">
        </div>
        <div class="relative z-10 hidden lg:block lg:absolute right-0 top-1/2 transform -translate-y-1/2">
        </div>
        <div class="overflow-hidden">
            <div class="flex -m-3 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['testimonials'] as $item)
                <div class="shrink-0 w-full p-3 snap-start">
                    <div class="flex flex-wrap justify-center -mx-4 items-center">
                        <div class="w-full sm:w-1/2 lg:w-5/12 mb-14 sm:mb-0">
                            <div class="max-w-sm mx-auto text-center">
                                <p class="text-xl font-heading">{{ $item['name'] }}</p><span class="text-sm text-(--b-text)">{{ $item['role'] }}</span>
                                <p class="leading-8 mt-6">{{ $item['quote'] }}</p>
                            </div>
                        </div>
                        <div class="w-full sm:w-1/2 lg:w-5/12 mb-14 sm:mb-0">
                            <div class="max-w-sm mx-auto text-center">
                                <p class="text-xl font-heading">{{ $item['text'] }}</p><span class="text-sm text-(--b-text)">{{ $item['text_2'] }}</span>
                                <p class="leading-8 mt-6">{{ $item['text_3'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                </div>
        </div>
        <div class="lg:hidden w-full flex mt-12 justify-around">
        </div>
    </div>
  </div>
</div>
