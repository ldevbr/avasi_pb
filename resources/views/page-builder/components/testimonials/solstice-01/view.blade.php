<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h1 class="pb-title text-center max-w-md lg:max-w-xl mx-auto mb-24 text-(--b-heading)">{{ $data['title'] }}</h1>
    <div class="h-96 mb-32 lg:mb-16">
      <div class="flex -mx-4 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
        @foreach ($data['testimonials'] as $item)
        <div class="shrink-0 w-full max-w-sm px-4 snap-start">
          <div class="pb-card border border-(--b-accent)/30 bg-(--b-background) shadow-sm p-8">
            <div class="flex items-center flex-wrap gap-4 mb-20">
              <div class="pb-card bg-(--b-accent)/10 overflow-hidden">
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'size-12'])
              </div>
              <div class="pb-card p-2 bg-(--b-surface)/50">
                <p class="pb-heading">{{ $item['name'] }}</p>
              </div>
            </div>
            <p class="pb-quote text-(--b-text)">{{ $item['quote'] }}</p>
          </div>
        </div>
        @endforeach
        <div class="shrink-0 w-full max-w-sm px-4 snap-start">
          <div class="pb-card border border-(--b-button-text)/20 bg-(--b-accent) shadow-sm px-8 lg:px-12 py-8 lg:py-14 relative">
            <div class="absolute bottom-20 -right-6">
              <svg xmlns="http://www.w3.org/2000/svg" width="57" height="65" viewbox="0 0 57 65" fill="none">
                <g filter="url(#filter0_d_185_4740)">
                  <path d="M2.57076 1.83274C2.48332 1.40567 2.93358 1.07136 3.304 1.28831L54.6184 31.3427C54.9928 31.5621 54.9274 32.133 54.5129 32.2634L28.9156 40.3103C28.8037 40.3455 28.7074 40.4198 28.6437 40.5201L15.5706 61.1005C15.3297 61.4798 14.7611 61.3746 14.6709 60.9341L2.57076 1.83274Z" fill="currentColor"></path>
                  <path d="M26.9838 39.4296L26.9837 39.4297L15.8744 56.9186L5.189 4.72764L50.666 31.3632L28.3433 38.3807C27.7839 38.5565 27.3024 38.9281 26.9838 39.4296Z" stroke="white" stroke-width="4"></path>
                </g>
                <defs><filter x="0.559814" y="0.220215" width="56.3052" height="64.1128" filterunits="userSpaceOnUse" color-interpolation-filters="sRGB"><feflood flood-opacity="0" result="BackgroundImageFix"></feflood><fecolormatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"></fecolormatrix><feoffset dy="1"></feoffset><fegaussianblur stddeviation="1"></fegaussianblur><fecolormatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.28 0"></fecolormatrix><feblend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_185_4740"></feblend><feblend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_185_4740" result="shape"></feblend></filter></defs>
              </svg>
            </div>
            <div class="flex items-center flex-wrap gap-4 mb-20">
              @if ($elements['image'])
              <div class="rounded-xl overflow-hidden">
                @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'w-full aspect-[4/3] max-h-[40rem]'])
              </div>
              @endif
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <div class="pb-card p-2 bg-(--b-accent)">
                <p class="pb-lead">{{ $data['subtitle'] }}</p>
              </div>
              @endif
            </div>
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="text-(--b-button-text)">{{ $data['extra_text'] }}</p>
            @endif
          </div>
        </div>
        </div>
    </div>
    <div class="flex mx-auto w-40 h-1.5 bg-(--b-accent)/10 rounded-full">
      <span class="block w-1/5 h-1.5 bg-(--b-accent) rounded-full"></span>
      <span class="block w-1/5 h-1.5 bg-transparent rounded-full"></span>
      <span class="block w-1/5 h-1.5 bg-transparent rounded-full"></span>
      <span class="block w-1/5 h-1.5 bg-transparent rounded-full"></span>
      <span class="block w-1/5 h-1.5 bg-transparent rounded-full"></span>
    </div>
  </div>
</div>
