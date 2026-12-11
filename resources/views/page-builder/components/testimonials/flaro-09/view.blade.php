<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="mb-5 text-6xl md:text-7xl font-bold font-heading text-center tracking-px-n leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="mb-16 text-lg text-(--b-text) font-medium text-center mx-auto md:max-w-xl">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-nowrap justify-center -m-1.5 mb-1.5">
      @foreach ($data['testimonials'] as $item)
      <div class="shrink-0 max-w-xs p-1.5">
        <div class="p-6 h-full bg-(--b-background)">
          <div class="flex flex-col justify-between h-full">
            <div class="pb-6">
              <div class="flex flex-wrap -m-0.5 mb-5">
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
              <p class="text-lg font-medium">{{ $item['quote'] }}</p>
            </div>
            <div>
              <div class="flex flex-wrap items-center -m-2">
                <div class="w-auto p-2">
                  @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => '', 'placeholderClass' => 'size-10 rounded-full'])
                </div>
                <div class="w-auto p-2">
                  <h3 class="text-base font-semibold text-(--b-heading)">{{ $item['name'] }}</h3>
                  <p class="text-(--b-text)">{{ $item['role'] }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-nowrap justify-center -m-1.5">
      @foreach ($data['items'] as $item)
      <div class="shrink-0 max-w-xs p-1.5">
        <div class="p-6 h-full bg-(--b-background)">
          <div class="flex flex-col justify-between h-full">
            <div class="pb-6">
              <div class="flex flex-wrap -m-0.5 mb-5">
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
              <p class="text-lg font-medium">{{ $item['title'] }}</p>
            </div>
            <div>
              <div class="flex flex-wrap items-center -m-2">
                <div class="w-auto p-2">
                  @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                </div>
                <div class="w-auto p-2">
                  <h3 class="text-base font-semibold text-(--b-heading)">{{ $item['text'] }}</h3>
                  <p class="text-(--b-text)">{{ $item['extra_text'] }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
