<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-9">
      @if ($elements['items'] && filled($data['items']))
      <div class="w-full sm:w-1/2 lg:w-1/5 p-9">
        <div class="px-4 py-2.5 h-full">
          @foreach ($data['items'] as $item)
          <p class="mb-0.5 text-sm font-semibold">{{ $item['text'] }}</p>
          @endforeach
          </div>
      </div>
      @endif
      <div class="w-full sm:w-1/2 lg:w-1/5 p-9">
        <div class="px-4 py-2.5 h-full">
          @if ($elements['badge'] && filled($data['badge']))
          <p class="mb-1 text-sm text-(--b-text) font-medium">{{ $data['badge'] }}</p>
          @endif
          <div class="flex flex-wrap items-center -m-1">
            <div class="w-auto p-1">
              <h3 class="font-heading text-2xl font-semibold text-(--b-heading)">{{ $data['title'] }}</h3>
            </div>
            <div class="w-auto p-1">
              <div class="flex flex-wrap items-center">
                <svg class="mr-0.5" width="12" height="12" viewbox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M1.96967 4.46967C1.67678 4.76256 1.67678 5.23744 1.96967 5.53033C2.26256 5.82322 2.73744 5.82322 3.03033 5.53033L1.96967 4.46967ZM6 1.5L6.53033 0.96967C6.23744 0.676777 5.76256 0.676777 5.46967 0.96967L6 1.5ZM8.96967 5.53033C9.26256 5.82322 9.73744 5.82322 10.0303 5.53033C10.3232 5.23744 10.3232 4.76256 10.0303 4.46967L8.96967 5.53033ZM5.25 10.5C5.25 10.9142 5.58579 11.25 6 11.25C6.41421 11.25 6.75 10.9142 6.75 10.5H5.25ZM3.03033 5.53033L6.53033 2.03033L5.46967 0.96967L1.96967 4.46967L3.03033 5.53033ZM5.46967 2.03033L8.96967 5.53033L10.0303 4.46967L6.53033 0.96967L5.46967 2.03033ZM5.25 1.5V10.5H6.75V1.5H5.25Z" fill="currentColor"></path>
                </svg>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <span class="text-sm text-(--b-accent) font-medium">{{ $data['subtitle'] }}</span>
                @endif
              </div>
            </div>
          </div>
          <div class="chart"></div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/5 p-9">
        <div class="px-4 py-2.5 h-full">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="mb-1 text-sm text-(--b-text) font-medium">{{ $data['extra_text'] }}</p>
          @endif
          <div class="flex flex-wrap items-center -m-1">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <div class="w-auto p-1">
              <h3 class="font-heading text-2xl font-semibold text-(--b-heading)">{{ $data['extra_text_2'] }}</h3>
            </div>
            @endif
            <div class="w-auto p-1">
              <div class="flex flex-wrap items-center">
                <svg class="mr-0.5" width="12" height="12" viewbox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M1.96967 4.46967C1.67678 4.76256 1.67678 5.23744 1.96967 5.53033C2.26256 5.82322 2.73744 5.82322 3.03033 5.53033L1.96967 4.46967ZM6 1.5L6.53033 0.96967C6.23744 0.676777 5.76256 0.676777 5.46967 0.96967L6 1.5ZM8.96967 5.53033C9.26256 5.82322 9.73744 5.82322 10.0303 5.53033C10.3232 5.23744 10.3232 4.76256 10.0303 4.46967L8.96967 5.53033ZM5.25 10.5C5.25 10.9142 5.58579 11.25 6 11.25C6.41421 11.25 6.75 10.9142 6.75 10.5H5.25ZM3.03033 5.53033L6.53033 2.03033L5.46967 0.96967L1.96967 4.46967L3.03033 5.53033ZM5.46967 2.03033L8.96967 5.53033L10.0303 4.46967L6.53033 0.96967L5.46967 2.03033ZM5.25 1.5V10.5H6.75V1.5H5.25Z" fill="currentColor"></path>
                </svg>
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <span class="text-sm text-(--b-accent) font-medium">{{ $data['extra_text_3'] }}</span>
                @endif
              </div>
            </div>
          </div>
          <div class="chart"></div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/5 p-9">
        <div class="px-4 py-2.5 h-full">
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="mb-1 text-sm text-(--b-text) font-medium">{{ $data['extra_text_4'] }}</p>
          @endif
          <div class="flex flex-wrap items-center -m-1">
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <div class="w-auto p-1">
              <h3 class="font-heading text-2xl font-semibold text-(--b-heading)">{{ $data['extra_text_5'] }}</h3>
            </div>
            @endif
            <div class="w-auto p-1">
              <div class="flex flex-wrap items-center">
                <svg class="mr-0.5" width="12" height="12" viewbox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M1.96967 4.46967C1.67678 4.76256 1.67678 5.23744 1.96967 5.53033C2.26256 5.82322 2.73744 5.82322 3.03033 5.53033L1.96967 4.46967ZM6 1.5L6.53033 0.96967C6.23744 0.676777 5.76256 0.676777 5.46967 0.96967L6 1.5ZM8.96967 5.53033C9.26256 5.82322 9.73744 5.82322 10.0303 5.53033C10.3232 5.23744 10.3232 4.76256 10.0303 4.46967L8.96967 5.53033ZM5.25 10.5C5.25 10.9142 5.58579 11.25 6 11.25C6.41421 11.25 6.75 10.9142 6.75 10.5H5.25ZM3.03033 5.53033L6.53033 2.03033L5.46967 0.96967L1.96967 4.46967L3.03033 5.53033ZM5.46967 2.03033L8.96967 5.53033L10.0303 4.46967L6.53033 0.96967L5.46967 2.03033ZM5.25 1.5V10.5H6.75V1.5H5.25Z" fill="currentColor"></path>
                </svg>
                @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                <span class="text-sm text-(--b-accent) font-medium">{{ $data['extra_text_6'] }}</span>
                @endif
              </div>
            </div>
          </div>
          <div class="chart"></div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/5 p-9">
        <div class="px-4 py-2.5 h-full">
          @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
          <p class="mb-1 text-sm text-(--b-text) font-medium">{{ $data['extra_text_7'] }}</p>
          @endif
          <div class="flex flex-wrap items-center -m-1">
            @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
            <div class="w-auto p-1">
              <h3 class="font-heading text-2xl font-semibold text-(--b-heading)">{{ $data['extra_text_8'] }}</h3>
            </div>
            @endif
            <div class="w-auto p-1">
              <div class="flex flex-wrap items-center">
                <svg class="mr-0.5" width="12" height="12" viewbox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M1.96967 4.46967C1.67678 4.76256 1.67678 5.23744 1.96967 5.53033C2.26256 5.82322 2.73744 5.82322 3.03033 5.53033L1.96967 4.46967ZM6 1.5L6.53033 0.96967C6.23744 0.676777 5.76256 0.676777 5.46967 0.96967L6 1.5ZM8.96967 5.53033C9.26256 5.82322 9.73744 5.82322 10.0303 5.53033C10.3232 5.23744 10.3232 4.76256 10.0303 4.46967L8.96967 5.53033ZM5.25 10.5C5.25 10.9142 5.58579 11.25 6 11.25C6.41421 11.25 6.75 10.9142 6.75 10.5H5.25ZM3.03033 5.53033L6.53033 2.03033L5.46967 0.96967L1.96967 4.46967L3.03033 5.53033ZM5.46967 2.03033L8.96967 5.53033L10.0303 4.46967L6.53033 0.96967L5.46967 2.03033ZM5.25 1.5V10.5H6.75V1.5H5.25Z" fill="currentColor"></path>
                </svg>
                @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                <span class="text-sm text-(--b-accent) font-medium">{{ $data['extra_text_9'] }}</span>
                @endif
              </div>
            </div>
          </div>
          <div class="chart"></div>
        </div>
      </div>
    </div>
  </div>
</div>
