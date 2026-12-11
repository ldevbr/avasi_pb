<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="lg:px-8">
      <div class="flex items-center jusitfy-between gap-4">
        <span class="hidden md:flex rounded-full w-16 h-16 border-2 border-(--b-accent) items-center justify-center text-(--b-text) hover:bg-(--b-accent) hover:text-(--b-background) transition duration-200">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
            <path d="M8.49995 12.8L14.2 18.4C14.6 18.8 15.2 18.8 15.6 18.4C16 18 16 17.4 15.6 17L10.7 12L15.6 7.00005C16 6.60005 16 6.00005 15.6 5.60005C15.4 5.40005 15.2 5.30005 14.9 5.30005C14.6 5.30005 14.4 5.40005 14.2 5.60005L8.49995 11.2C8.09995 11.7 8.09995 12.3 8.49995 12.8C8.49995 12.7 8.49995 12.7 8.49995 12.8Z" fill="currentColor"></path>
          </svg>
        </span>
        <div class="max-w-md md:max-w-lg lg:max-w-4xl mx-auto text-center">
            <div class="overflow-hidden">
                <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                    <div class="shrink-0 w-full p-5 snap-start">
                        @if ($elements['items'] && filled($data['items']))
                        @foreach ($data['items'] as $item)
                        <p class="text-(--b-text) text-xs font-bold mb-4 uppercase">{{ $item['text'] }}</p>
                        @endforeach
                        @endif
                        <h1 class="text-(--b-heading) text-3xl lg:text-5xl font-semibold mb-10 lg:max-w-2xl mx-auto leading-none font-heading">{{ $data['title'] }}</h1>
                        <div class="mb-2 w-20 h-20 relative mx-auto p-1">
                        </div>
                        @if ($elements['subtitle'] && filled($data['subtitle']))
                        <h2 class="text-2xl text-(--b-heading) font-semibold mb-1">{{ $data['subtitle'] }}</h2>
                        @endif
                        </div>
                    <div class="shrink-0 w-full p-5 snap-start">
                        @if ($elements['items_2'] && filled($data['items_2']))
                        @foreach ($data['items_2'] as $item)
                        <p class="text-(--b-text) text-xs font-bold mb-4 uppercase">{{ $item['text'] }}</p>
                        @endforeach
                        @endif
                        @if ($elements['extra_text'] && filled($data['extra_text']))
                        <h1 class="text-(--b-heading) text-3xl lg:text-5xl font-semibold mb-10 lg:max-w-2xl mx-auto leading-none font-heading">{{ $data['extra_text'] }}</h1>
                        @endif
                        <div class="mb-2 w-20 h-20 relative mx-auto p-1">
                        </div>
                        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                        <h2 class="text-2xl text-(--b-heading) font-semibold mb-1">{{ $data['extra_text_2'] }}</h2>
                        @endif
                        </div>
                    <div class="shrink-0 w-full p-5 snap-start">
                        @if ($elements['items_3'] && filled($data['items_3']))
                        @foreach ($data['items_3'] as $item)
                        <p class="text-(--b-text) text-xs font-bold mb-4 uppercase">{{ $item['text'] }}</p>
                        @endforeach
                        @endif
                        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                        <h1 class="text-(--b-heading) text-3xl lg:text-5xl font-semibold mb-10 lg:max-w-2xl mx-auto leading-none font-heading">{{ $data['extra_text_3'] }}</h1>
                        @endif
                        <div class="mb-2 w-20 h-20 relative mx-auto p-1">
                        </div>
                        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                        <h2 class="text-2xl text-(--b-heading) font-semibold mb-1">{{ $data['extra_text_4'] }}</h2>
                        @endif
                        </div>
                </div>
            </div>
          <div class="md:hidden mt-10 text-center">
            <span class="inline-flex rounded-full w-16 h-16 mr-4 border-2 border-(--b-accent) items-center justify-center text-(--b-text) hover:bg-(--b-accent) hover:text-(--b-background) transition duration-200">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                <path d="M8.49995 12.8L14.2 18.4C14.6 18.8 15.2 18.8 15.6 18.4C16 18 16 17.4 15.6 17L10.7 12L15.6 7.00005C16 6.60005 16 6.00005 15.6 5.60005C15.4 5.40005 15.2 5.30005 14.9 5.30005C14.6 5.30005 14.4 5.40005 14.2 5.60005L8.49995 11.2C8.09995 11.7 8.09995 12.3 8.49995 12.8C8.49995 12.7 8.49995 12.7 8.49995 12.8Z" fill="currentColor"></path>
              </svg>
            </span>
            <span class="inline-flex rounded-full w-16 h-16 border-2 border-(--b-accent) items-center justify-center text-(--b-text) hover:bg-(--b-accent) hover:text-(--b-background) transition duration-200">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                <path d="M15.54 11.29L9.87998 5.64004C9.78702 5.54631 9.67642 5.47191 9.55456 5.42115C9.4327 5.37038 9.30199 5.34424 9.16998 5.34424C9.03797 5.34424 8.90726 5.37038 8.78541 5.42115C8.66355 5.47191 8.55294 5.54631 8.45998 5.64004C8.27373 5.8274 8.16919 6.08085 8.16919 6.34504C8.16919 6.60922 8.27373 6.86267 8.45998 7.05004L13.41 12.05L8.45998 17C8.27373 17.1874 8.16919 17.4409 8.16919 17.705C8.16919 17.9692 8.27373 18.2227 8.45998 18.41C8.5526 18.5045 8.66304 18.5797 8.78492 18.6312C8.90679 18.6827 9.03767 18.7095 9.16998 18.71C9.30229 18.7095 9.43317 18.6827 9.55505 18.6312C9.67692 18.5797 9.78737 18.5045 9.87998 18.41L15.54 12.76C15.6415 12.6664 15.7225 12.5527 15.7779 12.4262C15.8333 12.2997 15.8619 12.1631 15.8619 12.025C15.8619 11.8869 15.8333 11.7503 15.7779 11.6238C15.7225 11.4973 15.6415 11.3837 15.54 11.29Z" fill="currentColor"></path>
              </svg>
            </span>
          </div>
        </div>
        <span class="hidden md:flex rounded-full w-16 h-16 border-2 border-(--b-accent) items-center justify-center text-(--b-text) hover:bg-(--b-accent) hover:text-(--b-background) transition duration-200">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
            <path d="M15.54 11.29L9.87998 5.64004C9.78702 5.54631 9.67642 5.47191 9.55456 5.42115C9.4327 5.37038 9.30199 5.34424 9.16998 5.34424C9.03797 5.34424 8.90726 5.37038 8.78541 5.42115C8.66355 5.47191 8.55294 5.54631 8.45998 5.64004C8.27373 5.8274 8.16919 6.08085 8.16919 6.34504C8.16919 6.60922 8.27373 6.86267 8.45998 7.05004L13.41 12.05L8.45998 17C8.27373 17.1874 8.16919 17.4409 8.16919 17.705C8.16919 17.9692 8.27373 18.2227 8.45998 18.41C8.5526 18.5045 8.66304 18.5797 8.78492 18.6312C8.90679 18.6827 9.03767 18.7095 9.16998 18.71C9.30229 18.7095 9.43317 18.6827 9.55505 18.6312C9.67692 18.5797 9.78737 18.5045 9.87998 18.41L15.54 12.76C15.6415 12.6664 15.7225 12.5527 15.7779 12.4262C15.8333 12.2997 15.8619 12.1631 15.8619 12.025C15.8619 11.8869 15.8333 11.7503 15.7779 11.6238C15.7225 11.4973 15.6415 11.3837 15.54 11.29Z" fill="currentColor"></path>
          </svg>
        </span>
      </div>
    </div>
  </div>
</div>
