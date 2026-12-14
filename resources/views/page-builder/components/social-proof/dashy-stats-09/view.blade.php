<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-9">
      @if ($elements['items_2'] && filled($data['items_2']))
      <div class="w-full sm:w-1/2 lg:w-1/5 p-9">
        <div class="px-4 py-2.5 h-full">
          @foreach ($data['items_2'] as $item)
          <p class="text-sm mb-0.5">{{ $item['text'] }}</p>
          @endforeach
          </div>
      </div>
      @endif
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <div class="w-full sm:w-1/2 lg:w-1/5 p-9">
        <div class="px-4 py-2.5 h-full">
          <p class="pb-heading mb-1 text-(--b-text)">{{ $item['title'] }}</p>
          <div class="flex flex-wrap items-center -m-1">
            <div class="w-auto p-1">
              <h3 class="pb-heading text-(--b-heading)">{{ $loop->iteration }}</h3>
            </div>
            <div class="w-auto p-1">
              <div class="flex flex-wrap items-center">
                <svg class="mr-0.5" width="12" height="12" viewbox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M1.96967 4.46967C1.67678 4.76256 1.67678 5.23744 1.96967 5.53033C2.26256 5.82322 2.73744 5.82322 3.03033 5.53033L1.96967 4.46967ZM6 1.5L6.53033 0.96967C6.23744 0.676777 5.76256 0.676777 5.46967 0.96967L6 1.5ZM8.96967 5.53033C9.26256 5.82322 9.73744 5.82322 10.0303 5.53033C10.3232 5.23744 10.3232 4.76256 10.0303 4.46967L8.96967 5.53033ZM5.25 10.5C5.25 10.9142 5.58579 11.25 6 11.25C6.41421 11.25 6.75 10.9142 6.75 10.5H5.25ZM3.03033 5.53033L6.53033 2.03033L5.46967 0.96967L1.96967 4.46967L3.03033 5.53033ZM5.46967 2.03033L8.96967 5.53033L10.0303 4.46967L6.53033 0.96967L5.46967 2.03033ZM5.25 1.5V10.5H6.75V1.5H5.25Z" fill="currentColor"></path>
                </svg>
                <span class="text-sm text-(--b-accent)">{{ $item['text'] }}</span>
              </div>
            </div>
          </div>
          <div class=""></div>
        </div>
      </div>
      @endforeach
      @endif
      </div>
  </div>
</div>
