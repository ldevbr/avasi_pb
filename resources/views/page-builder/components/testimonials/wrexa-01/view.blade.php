<div class="relative overflow-hidden overflow-x-clip">
  <div class="bg-(--b-heading) h-16 mb-32 sm:mb-52 text-(--b-background)">
  </div>
  <div class="container px-4 mx-auto">
    <div class="flex items-center mb-20">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="font-heading text-xl text-(--b-heading)">{{ $data['badge'] }}</span>
      @endif
      <div class="mx-4 rounded-full bg-(--b-heading) h-1 w-1 text-(--b-background)"></div>
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <span class="font-heading text-xl text-(--b-heading)">{{ $data['extra_text'] }}</span>
      @endif
    </div>
    <div class="max-w-4xl 3xl:max-w-6xl mx-auto">
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <div class="sm:flex mb-12 items-center">
        <div class="shrink-0 relative mr-5 mb-6 sm:mb-0">
          @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-16 h-16 rounded-full object-cover', 'placeholderClass' => 'w-16 h-16 rounded-full object-cover'])
        </div>
        <div class="sm:flex items-center sm:mr-20 mb-5 sm:mb-0">
          <h5 class="text-xl text-(--b-heading) font-mono">{{ $item['title'] }}</h5>
          <div class="ml-4 pl-4 border-l border-(--b-text)/20">
            <span class="text-(--b-text)">{{ $item['text'] }}</span>
          </div>
        </div>
        <svg width="130" height="22" viewbox="0 0 130 22" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M22 8.70801H13.6583L11 0.458008L8.34166 8.70801H0L6.80168 13.548L4.19835 21.5414L11 16.5913L17.8017 21.5414L15.1983 13.548L22 8.70801Z" fill="white"></path>
          <path d="M49 8.70801H40.6583L38 0.458008L35.3417 8.70801H27L33.8017 13.548L31.1984 21.5414L38 16.5913L44.8017 21.5414L42.1983 13.548L49 8.70801Z" fill="white"></path>
          <path d="M76 8.70801H67.6583L65 0.458008L62.3417 8.70801H54L60.8017 13.548L58.1984 21.5414L65 16.5913L71.8017 21.5414L69.1983 13.548L76 8.70801Z" fill="white"></path>
          <path d="M103 8.70801H94.6583L92 0.458008L89.3417 8.70801H81L87.8017 13.548L85.1984 21.5414L92 16.5913L98.8017 21.5414L96.1983 13.548L103 8.70801Z" fill="white"></path>
          <path d="M130 8.70801H121.658L119 0.458008L116.342 8.70801H108L114.802 13.548L112.198 21.5414L119 16.5913L125.802 21.5414L123.198 13.548L130 8.70801Z" fill="white"></path>
        </svg>
      </div>
      @endforeach
      @endif
      <div class="flex -mx-4 mb-32">
        <div class="w-10 px-4 relative">
          <span class="absolute bottom-0 left-0 ml-12 w-10 h-10 mb-12 transform -translate-x-1/2 flex items-center justify-center bg-(--b-background) border border-(--b-text)/20 rounded-full">
            <svg width="12" height="7" viewbox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M10 2L6 6L2 2" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
            </svg>
          </span>
        </div>
        <div class="w-3/4 px-4">
          <div class="pl-8 sm:pl-20">
            <h2 class="font-heading text-3xl sm:text-5xl 3xl:text-7xl text-(--b-heading) mb-14">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-(--b-text) font-light">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
      </div>
      </div>
  </div>
</div>
