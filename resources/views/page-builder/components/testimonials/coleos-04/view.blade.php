<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['images'] && filled($data['images']))
  @foreach ($data['images'] as $item)
  <div class="hidden lg:flex absolute top-1/2 right-0 transform -translate-y-1/2 -mr-64 items-center">
    @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'shadow-md rounded-2xl object-cover h-80 xl:h-96 mr-8', 'placeholderClass' => 'shadow-md rounded-2xl object-cover h-80 xl:h-96 mr-8 w-full'])
    @include('page-builder.partials.image', ['image' => $item['image_2'], 'class' => 'shadow-md rounded-2xl object-cover h-80 xl:h-96 opacity-50', 'placeholderClass' => 'shadow-md rounded-2xl object-cover h-80 xl:h-96 opacity-50 w-full'])
  </div>
  @endforeach
  @endif
  <div class="relative container px-4 mx-auto">
    <div class="flex flex-col xl:flex-row gap-8 justify-between">
      <div class="max-w-lg lg:max-w-md xl:max-w-lg">
        <div class="overflow-hidden">
            <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                <div class="shrink-0 w-full p-5 snap-start">
                    <div class="mb-16">
                      @if ($elements['badge'] && filled($data['badge']))
                      <h2 class="text-(--b-heading) text-2xl font-semibold mb-1">{{ $data['badge'] }}</h2>
                      @endif
                      @if ($elements['extra_text'] && filled($data['extra_text']))
                      <p class="text-(--b-text) text-lg">{{ $data['extra_text'] }}</p>
                      @endif
                    </div>
                    <h1 class="text-4xl md:text-5xl text-(--b-heading) font-semibold mb-16 leading-none font-heading">{{ $data['title'] }}</h1>
                </div>
                <div class="shrink-0 w-full p-5 snap-start">
                    <div class="mb-16">
                      @if ($elements['subtitle'] && filled($data['subtitle']))
                      <h2 class="text-(--b-heading) text-2xl font-semibold mb-1">{{ $data['subtitle'] }}</h2>
                      @endif
                      @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                      <p class="text-(--b-text) text-lg">{{ $data['extra_text_2'] }}</p>
                      @endif
                    </div>
                    @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                    <h1 class="text-4xl md:text-5xl text-(--b-heading) font-semibold mb-16 leading-none font-heading">{{ $data['extra_text_3'] }}</h1>
                    @endif
                </div>
                <div class="shrink-0 w-full p-5 snap-start">
                    <div class="mb-16">
                      @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                      <h2 class="text-(--b-heading) text-2xl font-semibold mb-1">{{ $data['extra_text_4'] }}</h2>
                      @endif
                      @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                      <p class="text-(--b-text) text-lg">{{ $data['extra_text_5'] }}</p>
                      @endif
                    </div>
                    @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                    <h1 class="text-4xl md:text-5xl text-(--b-heading) font-semibold mb-16 leading-none font-heading">{{ $data['extra_text_6'] }}</h1>
                    @endif
                </div>
            </div>
        </div>
        <div class="flex gap-6">
          <span class="rounded-full w-16 h-16 border-2 border-(--b-accent) flex items-center justify-center text-(--b-text) hover:bg-(--b-accent) hover:text-(--b-background) transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
              <path d="M8.49995 12.8L14.2 18.4C14.6 18.8 15.2 18.8 15.6 18.4C16 18 16 17.4 15.6 17L10.7 12L15.6 7.00005C16 6.60005 16 6.00005 15.6 5.60005C15.4 5.40005 15.2 5.30005 14.9 5.30005C14.6 5.30005 14.4 5.40005 14.2 5.60005L8.49995 11.2C8.09995 11.7 8.09995 12.3 8.49995 12.8C8.49995 12.7 8.49995 12.7 8.49995 12.8Z" fill="currentColor"></path>
            </svg>
          </span>
          <span class="rounded-full w-16 h-16 border-2 border-(--b-accent) flex items-center justify-center text-(--b-text) hover:bg-(--b-accent) hover:text-(--b-background) transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
              <path d="M15.54 11.29L9.87998 5.64004C9.78702 5.54631 9.67642 5.47191 9.55456 5.42115C9.4327 5.37038 9.30199 5.34424 9.16998 5.34424C9.03797 5.34424 8.90726 5.37038 8.78541 5.42115C8.66355 5.47191 8.55294 5.54631 8.45998 5.64004C8.27373 5.8274 8.16919 6.08085 8.16919 6.34504C8.16919 6.60922 8.27373 6.86267 8.45998 7.05004L13.41 12.05L8.45998 17C8.27373 17.1874 8.16919 17.4409 8.16919 17.705C8.16919 17.9692 8.27373 18.2227 8.45998 18.41C8.5526 18.5045 8.66304 18.5797 8.78492 18.6312C8.90679 18.6827 9.03767 18.7095 9.16998 18.71C9.30229 18.7095 9.43317 18.6827 9.55505 18.6312C9.67692 18.5797 9.78737 18.5045 9.87998 18.41L15.54 12.76C15.6415 12.6664 15.7225 12.5527 15.7779 12.4262C15.8333 12.2997 15.8619 12.1631 15.8619 12.025C15.8619 11.8869 15.8333 11.7503 15.7779 11.6238C15.7225 11.4973 15.6415 11.3837 15.54 11.29Z" fill="currentColor"></path>
            </svg>
          </span>
        </div>
      </div>
    </div>
  </div>
  </div>
