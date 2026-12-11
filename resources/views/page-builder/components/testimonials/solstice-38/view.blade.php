<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <h1 class="text-(--b-heading) text-center text-4xl lg:text-5xl font-bold font-heading mb-6">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="text-center text-(--b-accent) mb-20">{{ $data['subtitle'] }}</p>
    @endif
    <div class="bg-(--b-accent) rounded-4xl overflow-hidden px-4 lg:px-10 pt-8 lg:pt-16">
      <div class="flex flex-wrap items-end transform translate-y-14 -mx-4">
        @if ($elements['items'] && filled($data['items']))
        @foreach ($data['items'] as $item)
        <div class="w-full lg:w-1/3 p-4">
          <div class="border border-(--b-background)/20 py-14 px-8 bg-(--b-heading) rounded-3xl overflow-hidden text-(--b-background)">
            <h2 class="text-2xl font-semibold mb-8 text-(--b-heading)">{{ $item['text'] }}</h2>
            <div class="bg-(--b-heading) rounded-xs h-3 w-40 mb-3 text-(--b-background)"></div>
            <div class="bg-(--b-heading) rounded-xs h-3 w-full lg:w-full sm:w-72 mb-3 text-(--b-background)"></div>
            <div class="bg-(--b-heading) rounded-xs h-3 w-full lg:w-full sm:w-72 mb-3 text-(--b-background)"></div>
            <div class="bg-(--b-heading) rounded-xs h-3 w-52 text-(--b-background)"></div>
          </div>
        </div>
        @endforeach
        @endif
        <div class="w-full lg:w-1/3 p-4">
          <div class="border border-(--b-background)/20 py-14 px-8 bg-(--b-heading) rounded-3xl relative text-(--b-background)">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h2 class="text-2xl font-semibold mb-8 text-(--b-heading)">{{ $data['extra_text'] }}</h2>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p class="mb-16">{{ $data['extra_text_2'] }}</p>
            @endif
            <div class="flex items-center gap-4 flex-wrap">
              @if ($elements['image'])
              <div class="rounded-full bg-(--b-accent)/10 overflow-hidden">
                @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
              </div>
              @endif
              <div>
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <h2 class="font-semibold mb-1 text-(--b-heading)">{{ $data['extra_text_3'] }}</h2>
                @endif
                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                <p class="text-(--b-background) text-sm">{{ $data['extra_text_4'] }}</p>
                @endif
              </div>
            </div>
            <div class="absolute top-9 -right-8">
              <svg xmlns="http://www.w3.org/2000/svg" width="57" height="64" viewbox="0 0 57 64" fill="none">
                <g filter="url(#filter0_d_88_6472)">
                  <path d="M2.57223 2.30894C2.48388 1.88665 2.93594 1.55821 3.31025 1.77273L54.6047 31.1702C54.9842 31.3877 54.9212 31.9533 54.5031 32.0819L28.9159 39.9529C28.8038 39.9873 28.7074 40.0601 28.6435 40.1585L15.5764 60.2877C15.3334 60.662 14.759 60.5546 14.6676 60.1178L2.57223 2.30894Z" fill="currentColor"></path>
                  <path d="M15.88 56.1468L5.21394 5.16893L50.6111 31.1866L28.3279 38.0413C27.7673 38.2137 27.2853 38.5777 26.966 39.0695L15.88 56.1468Z" stroke="white" stroke-width="4"></path>
                </g>
                <defs><filter x="0.561035" y="0.705078" width="56.2952" height="62.8105" filterunits="userSpaceOnUse" color-interpolation-filters="sRGB"><feflood flood-opacity="0" result="BackgroundImageFix"></feflood><fecolormatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"></fecolormatrix><feoffset dy="1"></feoffset><fegaussianblur stddeviation="1"></fegaussianblur><fecolormatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.28 0"></fecolormatrix><feblend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_88_6472"></feblend><feblend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_88_6472" result="shape"></feblend></filter></defs>
              </svg>
            </div>
          </div>
        </div>
        </div>
    </div>
  </div>
</div>
