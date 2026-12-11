<div class="relative overflow-x-clip">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full object-contain object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
  @endif
  <div class="relative container px-4 mx-auto">
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full xl:w-1/2 px-4 mb-16 xl:mb-0">
          <div class="max-w-lg mx-auto">
            @if ($elements['badge'] && filled($data['badge']))
            <span class="text-sm font-semibold uppercase">{{ $data['badge'] }}</span>
            @endif
            <h1 class="font-heading text-3xl sm:text-4xl mt-2 mb-10 text-(--b-heading)">{{ $data['title'] }}</h1>
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block w-full sm:w-auto py-4 px-6 text-center font-heading font-medium text-base border'])
          </div>
        </div>
        <div class="w-full xl:w-1/2 px-4">
          <div class="flex flex-wrap -mx-4 items-center justify-center">
            @if ($elements['items'] && filled($data['items']))
            <div class="w-full md:w-auto xl:w-1/2 px-4 mb-8 md:mb-0">
              @foreach ($data['items'] as $item)
              <div class="max-w-xs mx-auto py-10 pl-6 pr-10 mb-8 bg-(--b-background) rounded-sm">
                <div class="flex items-center justify-center w-14 h-14 p-4 mb-6 rounded-md text-(--b-accent) bg-(--b-accent)/10">
                  <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12.5438 9.53998V10.7466C12.5438 11.1299 12.6204 11.4514 12.7714 11.7019C12.9798 12.0476 13.3219 12.2457 13.7102 12.2457C14.0907 12.2457 14.4688 12.0604 14.8339 11.6953L18.8194 7.70984C19.6945 6.83478 19.6945 5.41095 18.8194 4.53589L14.8339 0.550415C14.4688 0.18512 14.0907 0 13.7102 0C13.1296 0 12.5438 0.463623 12.5438 1.49908V2.59497C6.88552 2.92914 2.20132 7.27148 1.50515 12.9567C1.46615 13.2742 1.64669 13.5782 1.94424 13.6959C2.02846 13.7292 2.11617 13.7454 2.20278 13.7454C2.42214 13.7454 2.63491 13.6426 2.77041 13.4575C4.63772 10.9061 7.63589 9.38287 10.7904 9.38287C11.3749 9.38287 11.9627 9.43561 12.5438 9.53998Z" fill="currentColor"></path>
                    <path d="M22.0432 10.3041C21.7456 10.1862 21.4061 10.2843 21.217 10.5427C19.3499 13.0939 16.3517 14.6172 13.1972 14.6172C12.6127 14.6172 12.0249 14.5644 11.4437 14.4601V13.2534C11.4437 12.2179 10.8578 11.7543 10.2774 11.7543C9.89686 11.7543 9.51875 11.9396 9.15345 12.3049L5.16798 16.2902C4.2931 17.1652 4.2931 18.5891 5.16816 19.4643L9.15345 23.4496C9.51875 23.8149 9.89686 24 10.2774 24C10.8578 24 11.4437 23.5364 11.4437 22.5009V21.4051C17.1022 21.0709 21.7863 16.7285 22.4824 11.0435C22.5214 10.7258 22.3409 10.4218 22.0432 10.3041Z" fill="currentColor"></path>
                    <defs><rect width="24" height="24" fill="white"></rect></defs>
                  </svg>
                </div>
                <h4 class="font-heading font-medium mb-2 text-(--b-heading)">{{ $item['title'] }}</h4>
                <p class="text-sm leading-7">{{ $item['text'] }}</p>
              </div>
              @endforeach
              </div>
            @endif
            <div class="w-full md:w-auto xl:w-1/2 px-4">
              <div class="max-w-xs mx-auto py-10 pl-6 pr-10 bg-(--b-background) rounded-sm">
                <div class="flex items-center justify-center w-14 h-14 p-4 mb-6 rounded-md text-(--b-accent) bg-(--b-accent)/10">
                  <svg width="22" height="20" viewbox="0 0 22 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M6.27264 1.5H15.7006C17.0599 1.51525 18.3538 2.08993 19.2808 3.0902C20.2077 4.09048 20.6869 5.42903 20.6067 6.79412V13.322C20.6869 14.6871 20.2077 16.0256 19.2808 17.0259C18.3538 18.0262 17.0599 18.6009 15.7006 18.6161H6.27264C3.35273 18.6161 1.38477 16.2407 1.38477 13.322V6.79412C1.38477 3.87545 3.35273 1.5 6.27264 1.5Z" fill="currentColor" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M16.6529 7.06104L12.3874 10.4953C11.5802 11.1282 10.4486 11.1282 9.64141 10.4953L5.33936 7.06104" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
                @if ($elements['note'] && filled($data['note']))
                <h4 class="font-heading font-medium mb-2 text-(--b-heading)">{{ $data['note'] }}</h4>
                @endif
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <p class="text-sm leading-7">{{ $data['extra_text'] }}</p>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
