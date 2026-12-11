<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="relative">
      @if ($elements['images'] && filled($data['images']))
      @foreach ($data['images'] as $item)
      <div class="hidden sm:block absolute top-6 left-0 bg-(--b-accent)/10 rounded-xl px-6 pt-4">
        @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'h-16 sm:h-20 md:h-auto', 'placeholderClass' => 'h-16 sm:h-20 md:h-auto w-full'])
      </div>
      @endforeach
      @endif
      <div class="relative z-10">
        <div class="flex justify-center mb-6">
          <svg xmlns="http://www.w3.org/2000/svg" width="68" height="34" viewbox="0 0 68 34" fill="none">
            <path d="M2 34C1.99977 29.7976 2.8273 25.6364 4.43533 21.7539C6.04336 17.8713 8.40039 14.3436 11.3718 11.3721C14.3433 8.40056 17.8709 6.04346 21.7533 4.43539C25.6358 2.82732 29.7969 1.99977 33.9991 2C51.6726 2 66 16.3261 66 34" stroke="currentColor" stroke-width="4" stroke-miterlimit="10"></path>
            <path d="M9.22571 34.0001C9.22571 27.4085 11.8358 21.0869 16.4819 16.4259C21.128 11.765 27.4294 9.14648 33.9999 9.14648C40.5704 9.14648 46.8718 11.765 51.5179 16.4259C56.164 21.0869 58.7741 27.4085 58.7741 34.0001" stroke="currentColor" stroke-width="4" stroke-miterlimit="10"></path>
            <path d="M16.1339 34C16.1339 29.2617 18.0162 24.7174 21.3667 21.3669C24.7173 18.0163 29.2616 16.134 33.9999 16.134C38.7383 16.134 43.2826 18.0163 46.6331 21.3669C49.9836 24.7174 51.8659 29.2617 51.8659 34" stroke="currentColor" stroke-width="4" stroke-miterlimit="10"></path>
          </svg>
        </div>
        <h1 class="text-(--b-heading) text-4xl lg:text-5xl mb-10 font-bold font-heading text-center max-w-lg lg:max-w-3xl mx-auto">{{ $data['title'] }}</h1>
        <div class="flex justify-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full sm:w-auto text-center h-16 inline-flex items-center justify-center py-3 px-5 border shadow-sm font-bold font-heading'])</div>
      </div>
    </div>
  </div>
</div>
