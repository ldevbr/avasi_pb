<div class="overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="flex flex-wrap -mx-3 -mb-6">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 px-3 mb-10">
        <div class="max-w-xs mx-auto text-center">
          <span class="flex items-center justify-center mx-auto mb-8 w-28 h-16 bg-(--b-heading)/10">
            <svg class="text-(--b-accent) w-8 h-8" viewbox="0 0 32 32" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
              <g clip-path="url(#clip0)">
                <path d="M16 -0.0533447L0 15.7333L16 31.52L32 15.7333L16 -0.0533447ZM3.7708 15.7333L16 3.66718L21.172 8.77022L19.2864 10.6307L16 7.38889L7.5428 15.7333L10.828 18.9759L8.9424 20.8364L3.7708 15.7333ZM20.6876 15.7333L16 20.3596L11.3136 15.7333L16 11.1094L20.6876 15.7333ZM10.828 22.6968L12.7136 20.8364L16 24.0778L24.4584 15.7333L21.172 12.4907L23.0576 10.6303L28.2292 15.7333L16 27.7995L10.828 22.6968Z"></path>
              </g>
              <defs><clippath><rect class="text-(--b-accent) w-8 h-8" fill="white"></rect></clippath></defs>
            </svg>
          </span>
          <div>
            <h3 class="pb-heading mb-4 uppercase text-(--b-heading)">{{ $item['title'] }}</h3>
            <p class="text-(--b-heading)">{{ $item['text'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
