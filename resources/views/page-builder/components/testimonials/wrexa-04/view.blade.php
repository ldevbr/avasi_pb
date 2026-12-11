<div class="relative overflow-hidden overflow-x-clip">
  <div class="bg-(--b-heading) h-16 mb-32 sm:mb-52 text-(--b-background)">
  </div>
  <div class="container px-4 mx-auto">
    <div class="flex items-center mb-32">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="font-heading text-xl text-(--b-heading)">{{ $data['badge'] }}</span>
      @endif
      <div class="mx-4 rounded-full bg-(--b-heading) h-1 w-1 text-(--b-background)"></div>
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <span class="font-heading text-xl text-(--b-heading)">{{ $data['extra_text'] }}</span>
      @endif
    </div>
    <div class="flex justify-center relative">
      <div class="hidden md:block shrink-0 max-w-xl mr-24 -mt-12">
        <div class="pt-20 pb-24 pl-20 pr-12 border border-(--b-text)/20 rounded-sm">
          <h4 class="font-heading text-2xl text-(--b-heading) mb-6">{{ $data['title'] }}</h4>
          <svg width="130" height="22" viewbox="0 0 130 22" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M22 8.70801H13.6583L11 0.458008L8.34166 8.70801H0L6.80168 13.548L4.19835 21.5414L11 16.5913L17.8017 21.5414L15.1983 13.548L22 8.70801Z" fill="white"></path>
            <path d="M49 8.70801H40.6583L38 0.458008L35.3417 8.70801H27L33.8017 13.548L31.1984 21.5414L38 16.5913L44.8017 21.5414L42.1983 13.548L49 8.70801Z" fill="white"></path>
            <path d="M76 8.70801H67.6583L65 0.458008L62.3417 8.70801H54L60.8017 13.548L58.1984 21.5414L65 16.5913L71.8017 21.5414L69.1983 13.548L76 8.70801Z" fill="white"></path>
            <path d="M103 8.70801H94.6583L92 0.458008L89.3417 8.70801H81L87.8017 13.548L85.1984 21.5414L92 16.5913L98.8017 21.5414L96.1983 13.548L103 8.70801Z" fill="white"></path>
            <path d="M130 8.70801H121.658L119 0.458008L116.342 8.70801H108L114.802 13.548L112.198 21.5414L119 16.5913L125.802 21.5414L123.198 13.548L130 8.70801Z" fill="white"></path>
          </svg>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mt-8 mb-16 text-(--b-text) font-light">{{ $data['subtitle'] }}</p>
          @endif
          <div class="flex items-center">
            @if ($elements['image'])
            <div class="shrink-0 relative mr-5 mb-6 sm:mb-0">
              @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'w-12 h-12 rounded-full object-cover', 'placeholderClass' => 'w-12 h-12 rounded-full object-cover'])
            </div>
            @endif
            <div class="sm:flex items-center">
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <h5 class="text-xl text-(--b-heading) font-mono">{{ $data['extra_text_2'] }}</h5>
              @endif
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <div class="ml-4 pl-4 border-l border-(--b-text)/20">
                <span class="text-(--b-text)">{{ $data['extra_text_3'] }}</span>
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>
      <div class="md:shrink-0 w-full md:max-w-xl md:mr-24">
        <div class="pt-20 pb-24 px-8 3xl:pl-20 3xl:pr-12 border border-(--b-text)/20 rounded-sm">
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <h4 class="font-heading text-2xl text-(--b-heading) mb-6">{{ $data['extra_text_4'] }}</h4>
          @endif
          <svg width="130" height="22" viewbox="0 0 130 22" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M22 8.70801H13.6583L11 0.458008L8.34166 8.70801H0L6.80168 13.548L4.19835 21.5414L11 16.5913L17.8017 21.5414L15.1983 13.548L22 8.70801Z" fill="white"></path>
            <path d="M49 8.70801H40.6583L38 0.458008L35.3417 8.70801H27L33.8017 13.548L31.1984 21.5414L38 16.5913L44.8017 21.5414L42.1983 13.548L49 8.70801Z" fill="white"></path>
            <path d="M76 8.70801H67.6583L65 0.458008L62.3417 8.70801H54L60.8017 13.548L58.1984 21.5414L65 16.5913L71.8017 21.5414L69.1983 13.548L76 8.70801Z" fill="white"></path>
            <path d="M103 8.70801H94.6583L92 0.458008L89.3417 8.70801H81L87.8017 13.548L85.1984 21.5414L92 16.5913L98.8017 21.5414L96.1983 13.548L103 8.70801Z" fill="white"></path>
            <path d="M130 8.70801H121.658L119 0.458008L116.342 8.70801H108L114.802 13.548L112.198 21.5414L119 16.5913L125.802 21.5414L123.198 13.548L130 8.70801Z" fill="white"></path>
          </svg>
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <p class="mt-8 mb-16 text-(--b-text) font-light">{{ $data['extra_text_5'] }}</p>
          @endif
          <div class="sm:flex items-center">
            @if ($elements['image_2'])
            <div class="shrink-0 relative mr-5 mb-6 sm:mb-0">
              @include('page-builder.partials.image', ['image' => $data['image_2'], 'class' => 'w-12 h-12 rounded-full object-cover', 'placeholderClass' => 'w-12 h-12 rounded-full object-cover'])
            </div>
            @endif
            <div class="sm:flex items-center">
              @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
              <h5 class="text-xl text-(--b-heading) font-mono">{{ $data['extra_text_6'] }}</h5>
              @endif
              @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
              <div class="ml-4 pl-4 border-l border-(--b-text)/20">
                <span class="text-(--b-text)">{{ $data['extra_text_7'] }}</span>
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>
      <div class="hidden md:block shrink-0 max-w-xl mr-24 md:-mt-12 3xl:mt-0">
        <div class="pt-20 pb-24 pl-20 pr-12 border border-(--b-text)/20 rounded-sm">
          @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
          <h4 class="font-heading text-2xl text-(--b-heading) mb-6">{{ $data['extra_text_8'] }}</h4>
          @endif
          <svg width="130" height="22" viewbox="0 0 130 22" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M22 8.70801H13.6583L11 0.458008L8.34166 8.70801H0L6.80168 13.548L4.19835 21.5414L11 16.5913L17.8017 21.5414L15.1983 13.548L22 8.70801Z" fill="white"></path>
            <path d="M49 8.70801H40.6583L38 0.458008L35.3417 8.70801H27L33.8017 13.548L31.1984 21.5414L38 16.5913L44.8017 21.5414L42.1983 13.548L49 8.70801Z" fill="white"></path>
            <path d="M76 8.70801H67.6583L65 0.458008L62.3417 8.70801H54L60.8017 13.548L58.1984 21.5414L65 16.5913L71.8017 21.5414L69.1983 13.548L76 8.70801Z" fill="white"></path>
            <path d="M103 8.70801H94.6583L92 0.458008L89.3417 8.70801H81L87.8017 13.548L85.1984 21.5414L92 16.5913L98.8017 21.5414L96.1983 13.548L103 8.70801Z" fill="white"></path>
            <path d="M130 8.70801H121.658L119 0.458008L116.342 8.70801H108L114.802 13.548L112.198 21.5414L119 16.5913L125.802 21.5414L123.198 13.548L130 8.70801Z" fill="url(#paint0_linear_1312_10461)"></path>
            <defs><lineargradient x1="111" y1="21.5414" x2="120.5" y2="21.5414" gradientunits="userSpaceOnUse"><stop stop-color="white"><stop offset="1" stop-color="#BABABA" stop-opacity="0.2"></stop></stop></lineargradient></defs>
          </svg>
          @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
          <p class="mt-8 mb-16 text-(--b-text) font-light">{{ $data['extra_text_9'] }}</p>
          @endif
          <div class="flex items-center">
            @if ($elements['image_3'])
            <div class="shrink-0 relative mr-5 mb-6 sm:mb-0">
              @include('page-builder.partials.image', ['image' => $data['image_3'], 'class' => 'w-12 h-12 rounded-full object-cover', 'placeholderClass' => 'w-12 h-12 rounded-full object-cover'])
            </div>
            @endif
            <div class="sm:flex items-center">
              @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
              <h5 class="text-xl text-(--b-heading) font-mono">{{ $data['extra_text_10'] }}</h5>
              @endif
              @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
              <div class="ml-4 pl-4 border-l border-(--b-text)/20">
                <span class="text-(--b-text)">{{ $data['extra_text_11'] }}</span>
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>
      <div class="hidden 3xl:block shrink-0 max-w-xl -mt-12">
        <div class="pt-20 pb-24 pl-20 pr-12 border border-(--b-text)/20 rounded-sm">
          @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
          <h4 class="font-heading text-2xl text-(--b-heading) mb-6">{{ $data['extra_text_12'] }}</h4>
          @endif
          <svg width="130" height="22" viewbox="0 0 130 22" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M22 8.70801H13.6583L11 0.458008L8.34166 8.70801H0L6.80168 13.548L4.19835 21.5414L11 16.5913L17.8017 21.5414L15.1983 13.548L22 8.70801Z" fill="white"></path>
            <path d="M49 8.70801H40.6583L38 0.458008L35.3417 8.70801H27L33.8017 13.548L31.1984 21.5414L38 16.5913L44.8017 21.5414L42.1983 13.548L49 8.70801Z" fill="white"></path>
            <path d="M76 8.70801H67.6583L65 0.458008L62.3417 8.70801H54L60.8017 13.548L58.1984 21.5414L65 16.5913L71.8017 21.5414L69.1983 13.548L76 8.70801Z" fill="white"></path>
            <path d="M103 8.70801H94.6583L92 0.458008L89.3417 8.70801H81L87.8017 13.548L85.1984 21.5414L92 16.5913L98.8017 21.5414L96.1983 13.548L103 8.70801Z" fill="white"></path>
            <path d="M130 8.70801H121.658L119 0.458008L116.342 8.70801H108L114.802 13.548L112.198 21.5414L119 16.5913L125.802 21.5414L123.198 13.548L130 8.70801Z" fill="white"></path>
          </svg>
          @if ($elements['extra_text_13'] && filled($data['extra_text_13']))
          <p class="mt-8 mb-16 text-(--b-text) font-light">{{ $data['extra_text_13'] }}</p>
          @endif
          <div class="flex items-center">
            @if ($elements['image_4'])
            <div class="shrink-0 relative mr-5 mb-6 sm:mb-0">
              @include('page-builder.partials.image', ['image' => $data['image_4'], 'class' => 'w-12 h-12 rounded-full object-cover', 'placeholderClass' => 'w-12 h-12 rounded-full object-cover'])
            </div>
            @endif
            <div class="sm:flex items-center">
              @if ($elements['extra_text_14'] && filled($data['extra_text_14']))
              <h5 class="text-xl text-(--b-heading) font-mono">{{ $data['extra_text_14'] }}</h5>
              @endif
              @if ($elements['extra_text_15'] && filled($data['extra_text_15']))
              <div class="ml-4 pl-4 border-l border-(--b-text)/20">
                <span class="text-(--b-text)">{{ $data['extra_text_15'] }}</span>
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
