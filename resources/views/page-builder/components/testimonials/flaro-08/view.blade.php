<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative z-10">
    <div class="flex flex-wrap justify-between items-end -m-2 mb-12">
      <div class="w-auto p-2">
        <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
      </div>
      <div class="w-auto p-2">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link'])</div>
    </div>
    <div class="flex flex-wrap -m-2">
      @foreach ($data['testimonials'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/4 p-2">
        <div class="pb-card px-8 py-6 h-full bg-(--b-background)/80">
          <div class="flex flex-col justify-between h-full">
            <div class="mb-7 block">
              <div class="flex flex-wrap -m-0.5 mb-6">
                <div class="w-auto p-0.5">
                  <svg width="19" height="18" viewbox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9.30769 0L12.1838 5.82662L18.6154 6.76111L13.9615 11.2977L15.0598 17.7032L9.30769 14.6801L3.55554 17.7032L4.65385 11.2977L0 6.76111L6.43162 5.82662L9.30769 0Z" fill="currentColor"></path>
                  </svg>
                </div>
                <div class="w-auto p-0.5">
                  <svg width="19" height="18" viewbox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9.30769 0L12.1838 5.82662L18.6154 6.76111L13.9615 11.2977L15.0598 17.7032L9.30769 14.6801L3.55554 17.7032L4.65385 11.2977L0 6.76111L6.43162 5.82662L9.30769 0Z" fill="currentColor"></path>
                  </svg>
                </div>
                <div class="w-auto p-0.5">
                  <svg width="19" height="18" viewbox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9.30769 0L12.1838 5.82662L18.6154 6.76111L13.9615 11.2977L15.0598 17.7032L9.30769 14.6801L3.55554 17.7032L4.65385 11.2977L0 6.76111L6.43162 5.82662L9.30769 0Z" fill="currentColor"></path>
                  </svg>
                </div>
                <div class="w-auto p-0.5">
                  <svg width="19" height="18" viewbox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9.30769 0L12.1838 5.82662L18.6154 6.76111L13.9615 11.2977L15.0598 17.7032L9.30769 14.6801L3.55554 17.7032L4.65385 11.2977L0 6.76111L6.43162 5.82662L9.30769 0Z" fill="currentColor"></path>
                  </svg>
                </div>
                <div class="w-auto p-0.5">
                  <svg width="19" height="18" viewbox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9.30769 0L12.1838 5.82662L18.6154 6.76111L13.9615 11.2977L15.0598 17.7032L9.30769 14.6801L3.55554 17.7032L4.65385 11.2977L0 6.76111L6.43162 5.82662L9.30769 0Z" fill="currentColor"></path>
                  </svg>
                </div>
              </div>
              <h3 class="pb-heading mb-6 text-(--b-heading)">{{ $item['name'] }}</h3>
              <p class="pb-quote">{{ $item['quote'] }}</p>
            </div>
            <div class="block">
              <p>{{ $item['role'] }}</p>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
