<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="border border-(--b-button-text)/20 rounded-4xl px-8">
      <div class="flex justify-center mb-6">
        <svg xmlns="http://www.w3.org/2000/svg" width="68" height="34" viewbox="0 0 68 34" fill="none">
          <path d="M2 34C1.99977 29.7976 2.8273 25.6364 4.43533 21.7539C6.04336 17.8713 8.40039 14.3436 11.3718 11.3721C14.3433 8.40056 17.8709 6.04346 21.7533 4.43539C25.6358 2.82732 29.7969 1.99977 33.9991 2C51.6726 2 66 16.3261 66 34" stroke="currentColor" stroke-width="4" stroke-miterlimit="10"></path>
          <path d="M9.22583 34.0001C9.22583 27.4085 11.836 21.0869 16.482 16.4259C21.1281 11.765 27.4295 9.14648 34 9.14648C40.5705 9.14648 46.872 11.765 51.518 16.4259C56.1641 21.0869 58.7742 27.4085 58.7742 34.0001" stroke="currentColor" stroke-width="4" stroke-miterlimit="10"></path>
          <path d="M16.134 34C16.134 29.2617 18.0163 24.7174 21.3669 21.3669C24.7174 18.0163 29.2617 16.134 34 16.134C38.7384 16.134 43.2827 18.0163 46.6332 21.3669C49.9837 24.7174 51.866 29.2617 51.866 34" stroke="currentColor" stroke-width="4" stroke-miterlimit="10"></path>
        </svg>
      </div>
      <h1 class="text-(--b-button-text) text-4xl lg:text-5xl font-bold font-heading mb-6 text-center max-w-lg lg:max-w-2xl mx-auto">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-(--b-button-text) text-center mb-10">{{ $data['subtitle'] }}</p>
      @endif
      <div class="flex justify-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full sm:w-auto text-center py-5 px-8 mb-8 h-16 inline-flex items-center justify-center border shadow-sm font-bold font-heading'])</div>
    </div>
  </div>
</div>
