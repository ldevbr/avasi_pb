<div class="relative overflow-hidden overflow-x-clip">
  <div class="bg-(--b-heading) h-16 mb-32 sm:mb-52 text-(--b-background)">
  </div>
  <div class="container px-4 mx-auto">
    <div class="flex items-center mb-18">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="font-heading text-xl text-(--b-heading)">{{ $data['badge'] }}</span>
      @endif
      <div class="mx-4 rounded-full bg-(--b-heading) h-1 w-1 text-(--b-background)"></div>
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <span class="font-heading text-xl text-(--b-heading)">{{ $data['extra_text'] }}</span>
      @endif
    </div>
    <div class="max-w-4xl mx-auto text-center mb-32">
      <h2 class="font-heading text-5xl sm:text-6xl text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    <div class="flex justify-center mb-24">
      @foreach ($data['testimonials'] as $item)
      <div class="hidden md:block w-full md:w-auto mr-8 shrink-0">
        <div class="max-w-md mx-auto px-8 pt-12 pb-20 h-full border border-(--b-text)/20 rounded-sm">
          <div class="flex mb-10 items-center justify-between">
            <div class="flex items-center">
              <div class="shrink-0 relative mr-4">
                @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'w-12 h-12 rounded-full object-cover', 'placeholderClass' => 'w-12 h-12 rounded-full object-cover size-10'])
              </div>
              <span class="text-lg text-(--b-heading)">{{ $item['name'] }}</span>
            </div>
            <svg width="130" height="22" viewbox="0 0 130 22" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M22 8.70801H13.6583L11 0.458008L8.34166 8.70801H0L6.80168 13.548L4.19835 21.5414L11 16.5913L17.8017 21.5414L15.1983 13.548L22 8.70801Z" fill="white"></path>
              <path d="M49 8.70801H40.6583L38 0.458008L35.3417 8.70801H27L33.8017 13.548L31.1984 21.5414L38 16.5913L44.8017 21.5414L42.1983 13.548L49 8.70801Z" fill="white"></path>
              <path d="M76 8.70801H67.6583L65 0.458008L62.3417 8.70801H54L60.8017 13.548L58.1984 21.5414L65 16.5913L71.8017 21.5414L69.1983 13.548L76 8.70801Z" fill="white"></path>
              <path d="M103 8.70801H94.6583L92 0.458008L89.3417 8.70801H81L87.8017 13.548L85.1984 21.5414L92 16.5913L98.8017 21.5414L96.1983 13.548L103 8.70801Z" fill="white"></path>
              <path d="M130 8.70801H121.658L119 0.458008L116.342 8.70801H108L114.802 13.548L112.198 21.5414L119 16.5913L125.802 21.5414L123.198 13.548L130 8.70801Z" fill="white"></path>
            </svg>
          </div>
          <p class="text-xl text-(--b-text) font-light">{{ $item['quote'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
    <div class="text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full sm:w-auto px-7 py-4 text-center font-medium'])</div>
  </div>
</div>
