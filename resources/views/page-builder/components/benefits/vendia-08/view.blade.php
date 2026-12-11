<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-md mb-20">
      <h3 class="text-4xl sm:text-5xl font-bold text-(--b-heading) mb-5">{{ $data['title'] }}</h3>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-(--b-text)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mb-6 -mx-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full sm:w-1/2 lg:w-1/4 px-4 mb-6">
        <div class="flex flex-col max-w-md h-full mx-auto px-10 py-12 bg-(--b-surface)">
          <svg width="60" height="60" viewbox="0 0 60 60" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M50 17.5L30 7.5L10 17.5M50 17.5L30 27.5M50 17.5V42.5L30 52.5M30 27.5L10 17.5M30 27.5V52.5M10 17.5V42.5L30 52.5" stroke="url(#paint0_linear_2279_1087)" stroke-width="2.5" stroke-linejoin="round"></path>
            <defs><lineargradient x1="10" y1="7.5" x2="59.8242" y2="25.9051" gradientunits="userSpaceOnUse"><stop stop-color="#FBFF25"><stop offset="0.21875" stop-color="#E7E542"><stop offset="0.453125" stop-color="#AAEA5E"><stop offset="0.697917" stop-color="#51D9C6"><stop offset="1" stop-color="#4AA8FF"></stop></stop></stop></stop></stop></lineargradient></defs>
          </svg>
          <h4 class="mt-auto pt-8 text-2xl font-bold text-(--b-heading)">{{ $item['title'] }}</h4>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
