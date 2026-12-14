  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-3">
      @foreach ($data['items'] as $item)
      <div class="w-full sm:w-1/2 lg:w-1/5 p-3">
        <div class="pb-card px-5 py-3 h-full bg-(--b-background)">
          <p class="pb-heading mb-2.5 text-(--b-text)">{{ $item['title'] }}</p>
          <div class="flex flex-wrap items-center mb-2 -m-1">
            <div class="w-auto p-1">
              <h3 class="text-(--b-heading)">{{ $item['text'] }}</h3>
            </div>
            <div class="w-auto p-1">
              <div class="flex flex-wrap items-center py-px px-1 border border-(--b-accent) rounded-full">
                <svg class="mr-0.5" width="15" height="10" viewbox="0 0 15 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8.16667 0.916748C7.75245 0.916748 7.41667 1.25253 7.41667 1.66675C7.41667 2.08096 7.75245 2.41675 8.16667 2.41675V0.916748ZM13.5 1.66675H14.25C14.25 1.25253 13.9142 0.916748 13.5 0.916748V1.66675ZM12.75 7.00008C12.75 7.41429 13.0858 7.75008 13.5 7.75008C13.9142 7.75008 14.25 7.41429 14.25 7.00008H12.75ZM0.96967 7.80308C0.676777 8.09598 0.676777 8.57085 0.96967 8.86374C1.26256 9.15664 1.73744 9.15664 2.03033 8.86374L0.96967 7.80308ZM5.5 4.33341L6.03033 3.80308C5.73744 3.51019 5.26256 3.51019 4.96967 3.80308L5.5 4.33341ZM8.16667 7.00008L7.63634 7.53041C7.92923 7.8233 8.4041 7.8233 8.697 7.53041L8.16667 7.00008ZM8.16667 2.41675H13.5V0.916748H8.16667V2.41675ZM12.75 1.66675V7.00008H14.25V1.66675H12.75ZM2.03033 8.86374L6.03033 4.86374L4.96967 3.80308L0.96967 7.80308L2.03033 8.86374ZM4.96967 4.86374L7.63634 7.53041L8.697 6.46975L6.03033 3.80308L4.96967 4.86374ZM8.697 7.53041L14.0303 2.19708L12.9697 1.13642L7.63634 6.46975L8.697 7.53041Z" fill="currentColor"></path>
                </svg>
                <span class="text-sm text-(--b-accent)">{{ $item['extra_text'] }}</span>
              </div>
            </div>
          </div>
          <p class="text-sm text-(--b-text)">{{ $item['extra_text_2'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
  @endif
