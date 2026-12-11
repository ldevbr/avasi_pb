<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="flex flex-wrap -mx-4 items-center">
      @if ($elements['image'])
      <div class="w-full md:w-1/2 px-4 mb-10 md:mb-0">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-full max-w-lg mx-auto h-128 object-cover border-3 border-(--b-accent) rounded-2xl shadow-md', 'placeholderClass' => 'block w-full max-w-lg mx-auto h-128 object-cover border-3 border-(--b-accent) rounded-2xl shadow-md'])
      </div>
      @endif
      <div class="w-full md:w-1/2 px-4">
        <div class="mb-6 text-(--b-accent) opacity-10">
          <svg width="75" height="64" viewbox="0 0 75 64" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M74.1252 0.631112L72.2546 13.9596C68.5132 13.6478 65.4734 14.2714 63.1351 15.8303C60.7967 17.3112 59.1599 19.4937 58.2246 22.3776C57.3672 25.1836 57.2113 28.4573 57.7569 32.1986H74.1252V64H42.3239V32.1986C42.3239 20.9746 44.935 12.4787 50.1573 6.71079C55.3796 0.864946 63.3689 -1.16161 74.1252 0.631112ZM31.8014 0.631112L29.9307 13.9596C26.1894 13.6478 23.1495 14.2714 20.8112 15.8303C18.4729 17.3112 16.836 19.4937 15.9007 22.3776C15.0433 25.1836 14.8874 28.4573 15.433 32.1986H31.8014V64H0V32.1986C0 20.9746 2.61114 12.4787 7.83342 6.71079C13.0557 0.864946 21.045 -1.16161 31.8014 0.631112Z" fill="currentColor"></path>
          </svg>
        </div>
        <div class="overflow-hidden">
            <div class="flex overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="shrink-0 w-full snap-start">
                    <h1 class="max-w-md text-2xl lg:text-3xl font-extrabold font-heading mb-12 text-(--b-heading)">{{ $data['title'] }}</h1>
                    @if ($elements['subtitle'] && filled($data['subtitle']))
                    <h4 class="text-xl font-extrabold text-(--b-heading)">{{ $data['subtitle'] }}</h4>
                    @endif
                    @if ($elements['extra_text'] && filled($data['extra_text']))
                    <span class="block mb-12 text-(--b-text) font-bold">{{ $data['extra_text'] }}</span>
                    @endif
                </div>
                <div class="shrink-0 w-full snap-start">
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <h1 class="max-w-md text-2xl lg:text-3xl font-extrabold font-heading mb-12 text-(--b-heading)">{{ $data['extra_text_2'] }}</h1>
                    @endif
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <h4 class="text-xl font-extrabold text-(--b-heading)">{{ $data['extra_text_3'] }}</h4>
                    @endif
                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                    <span class="block mb-12 text-(--b-text) font-bold">{{ $data['extra_text_4'] }}</span>
                    @endif
                </div>
                <div class="shrink-0 w-full snap-start">
                    @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                    <h1 class="max-w-md text-2xl lg:text-3xl font-extrabold font-heading mb-12 text-(--b-heading)">{{ $data['extra_text_5'] }}</h1>
                    @endif
                    @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                    <h4 class="text-xl font-extrabold text-(--b-heading)">{{ $data['extra_text_6'] }}</h4>
                    @endif
                    @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                    <span class="block mb-12 text-(--b-text) font-bold">{{ $data['extra_text_7'] }}</span>
                    @endif
                </div>
            </div>
        </div>
        <div class="flex items-center">
        </div>
      </div>
    </div>
  </div>
</div>
