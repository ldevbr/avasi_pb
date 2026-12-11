<div class="relative overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center -m-6 lg:-m-11">
      <div class="w-full lg:w-1/2 p-6 lg:p-11">
        <div class="lg:max-w-xl">
          <h2 class="mb-5 font-heading text-6xl sm:text-7xl font-bold text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-9 text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn font-heading w-full lg:w-auto px-6 py-3 text-base font-medium'])
        </div>
      </div>
      <div class="w-full lg:w-1/2 p-6 lg:p-11">
        <div class="lg:max-w-md ml-auto">
          <div class="flex flex-wrap w-full lg:-m-3">
            @foreach ($data['benefits'] as $item)
            <div class="w-full p-3">
              <div class="p-4 bg-(--b-background) rounded-2xl shadow-2xl">
                <div class="flex flex-wrap items-center -m-2">
                  <div class="w-auto p-2">
                    <div class="flex items-center justify-center w-11 h-11 bg-gradient-red rounded-full">
                      <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 13V6C20 4.89543 19.1046 4 18 4H6C4.89543 4 4 4.89543 4 6V13M20 13V18C20 19.1046 19.1046 20 18 20H6C4.89543 20 4 19.1046 4 18V13M20 13H17.4142C17.149 13 16.8946 13.1054 16.7071 13.2929L14.2929 15.7071C14.1054 15.8946 13.851 16 13.5858 16H10.4142C10.149 16 9.89464 15.8946 9.70711 15.7071L7.29289 13.2929C7.10536 13.1054 6.851 13 6.58579 13H4" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                    </div>
                  </div>
                  <div class="w-auto p-2">
                    <h3 class="font-heading font-medium text-(--b-heading) text-base">{{ $item['title'] }}</h3>
                    <p class="text-xs text-(--b-text)">{{ $item['text'] }}</p>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
