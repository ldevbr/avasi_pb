<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-xs mx-auto md:max-w-none">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full md:w-1/3 px-4 mb-6 md:mb-0">
          <div class="pt-6 text-center pb-12 md:pb-6 md:pr-4 lg:pr-0 border-b md:border-b-0 md:border-r border-(--b-text)/10">
            <div class="flex mb-4 items-center justify-center">
              <span class="flex items-center justify-center w-10 h-10 mr-4 bg-(--b-heading)/10 border border-(--b-background)/20 rounded-full">
                <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M7.15647 6.8633L9.32107 2.50313C9.59895 1.9434 10.4017 1.9434 10.6796 2.50313L12.8442 6.8633L17.6849 7.5668C18.306 7.65706 18.5535 8.41614 18.1039 8.85159L14.6018 12.2431L15.4283 17.0345C15.5344 17.6498 14.8848 18.119 14.3291 17.8284L10.0003 15.565L5.67155 17.8284C5.11583 18.119 4.46623 17.6498 4.57237 17.0345L5.39887 12.2431L1.89678 8.85159C1.44714 8.41614 1.69468 7.65706 2.31576 7.5668L7.15647 6.8633Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
              <span class="text-5xl font-bold text-(--b-heading)">{{ $data['title'] }}</span>
            </div>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <span class="text-lg text-(--b-heading)">{{ $data['subtitle'] }}</span>
            @endif
          </div>
        </div>
        <div class="w-full md:w-1/3 px-4 mb-6 md:mb-0">
          <div class="pt-6 text-center pb-12 md:pb-6 md:pr-4 lg:pr-0 border-b md:border-b-0 md:border-r border-(--b-text)/10">
            <div class="flex mb-4 items-center justify-center">
              <span class="flex items-center justify-center w-10 h-10 mr-4 bg-(--b-heading)/10 border border-(--b-background)/20 rounded-full">
                <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M4.16699 16.6667V15.8333C4.16699 12.6117 6.77866 10 10.0003 10V10C13.222 10 15.8337 12.6117 15.8337 15.8333V16.6667" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M10.0003 10C11.8413 10 13.3337 8.50761 13.3337 6.66666C13.3337 4.82571 11.8413 3.33333 10.0003 3.33333C8.15938 3.33333 6.66699 4.82571 6.66699 6.66666C6.66699 8.50761 8.15938 10 10.0003 10Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <span class="text-5xl font-bold text-(--b-heading)">{{ $data['extra_text'] }}</span>
              @endif
            </div>
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="text-lg text-(--b-heading)">{{ $data['extra_text_2'] }}</span>
            @endif
          </div>
        </div>
        <div class="w-full md:w-1/3 px-4">
          <div class="py-6 text-center">
            <div class="flex mb-4 items-center justify-center">
              <span class="flex items-center justify-center w-10 h-10 mr-4 bg-(--b-heading)/10 border border-(--b-background)/20 rounded-full">
                <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <g clip-path="url(#clip0_2987_20812)">
                    <path d="M10 5L10 10L15 10" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M10.0003 18.3333C14.6027 18.3333 18.3337 14.6024 18.3337 10C18.3337 5.39763 14.6027 1.66667 10.0003 1.66667C5.39795 1.66667 1.66699 5.39763 1.66699 10C1.66699 14.6024 5.39795 18.3333 10.0003 18.3333Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </g>
                </svg>
              </span>
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <span class="text-5xl font-bold text-(--b-heading)">{{ $data['extra_text_3'] }}</span>
              @endif
            </div>
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <span class="text-lg text-(--b-heading)">{{ $data['extra_text_4'] }}</span>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
