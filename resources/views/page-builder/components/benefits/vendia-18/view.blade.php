<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-lg mb-20">
      <h3 class="font-heading text-4xl sm:text-5xl font-bold text-(--b-heading)">{{ $data['title'] }}</h3>
    </div>
    <div class="flex flex-wrap items-end -mx-4 -mb-12">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-12">
        <div class="max-w-2xs">
          <div class="mb-8">
            <svg width="50" height="50" viewbox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M40.475 32.142C39.8933 31.5603 39.1525 31.1638 38.3458 31.0025L33.3718 30.0077C30.6461 29.4626 27.8164 29.8415 25.3302 31.0846L24.669 31.4152C22.1827 32.6583 19.3531 33.0373 16.6274 32.4921L12.6029 31.6872C11.2368 31.414 9.82455 31.8416 8.83945 32.8267M16.6663 8.33325H33.3329L31.2496 10.4166V21.1907C31.2496 22.2958 31.6886 23.3556 32.47 24.137L42.8866 34.5536C45.5115 37.1785 43.6525 41.6666 39.9404 41.6666H10.0588C6.3467 41.6666 4.48768 37.1785 7.11253 34.5536L17.5292 24.137C18.3106 23.3556 18.7496 22.2958 18.7496 21.1907V10.4166L16.6663 8.33325Z" stroke="url(#paint0_linear_2283_1191)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <defs><lineargradient x1="5.88379" y1="8.33325" x2="49.9843" y2="29.3535" gradientunits="userSpaceOnUse"><stop stop-color="#FBFF25"><stop offset="0.21875" stop-color="#E7E542"><stop offset="0.453125" stop-color="#AAEA5E"><stop offset="0.697917" stop-color="#51D9C6"><stop offset="1" stop-color="#4AA8FF"></stop></stop></stop></stop></stop></lineargradient></defs>
            </svg>
          </div>
          <h4 class="text-2xl font-bold text-(--b-heading) mb-4">{{ $item['title'] }}</h4>
          <p class="text-(--b-text)">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
