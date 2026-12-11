<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="md:max-w-2xl">
      <h2 class="mb-9 text-6xl md:text-8xl xl:text-9xl text-(--b-heading) font-bold tracking-px-n leading-none">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-36 text-(--b-heading)/70">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -m-3">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 p-3">
        <div class="p-7 bg-(--b-heading) border border-(--b-background)/20 rounded-3xl text-(--b-background)">
          <div class="flex flex-wrap -m-4">
            <div class="w-auto p-4">
              <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M4.66669 5.83329C4.66669 5.18896 5.18902 4.66663 5.83335 4.66663H22.1667C22.811 4.66663 23.3334 5.18896 23.3334 5.83329V8.16663C23.3334 8.81096 22.811 9.33329 22.1667 9.33329H5.83335C5.18902 9.33329 4.66669 8.81096 4.66669 8.16663V5.83329Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M4.66669 15.1666C4.66669 14.5223 5.18902 14 5.83335 14H12.8334C13.4777 14 14 14.5223 14 15.1666V22.1666C14 22.811 13.4777 23.3333 12.8334 23.3333H5.83335C5.18902 23.3333 4.66669 22.811 4.66669 22.1666V15.1666Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M18.6667 15.1666C18.6667 14.5223 19.189 14 19.8334 14H22.1667C22.811 14 23.3334 14.5223 23.3334 15.1666V22.1666C23.3334 22.811 22.811 23.3333 22.1667 23.3333H19.8334C19.189 23.3333 18.6667 22.811 18.6667 22.1666V15.1666Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </div>
            <div class="flex-1 p-4">
              <h3 class="mb-3 text-lg font-semibold text-(--b-heading)">{{ $item['title'] }}</h3>
              <p class="text-(--b-background) font-medium">{{ $item['text'] }}</p>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
