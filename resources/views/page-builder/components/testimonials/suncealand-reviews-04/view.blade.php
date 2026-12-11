<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 px-4 mb-16 lg:mb-0">
        <div class="max-w-sm mx-auto">
          <div class="inline-flex items-center px-5 py-2 bg-(--b-background) rounded-full mb-16">
            <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
            @if ($elements['badge'] && filled($data['badge']))
            <span class="uppercase text-sm font-medium tracking-tight">{{ $data['badge'] }}</span>
            @endif
          </div>
          <h1 class="font-heading text-6xl font-semibold mb-10 text-(--b-heading)">{{ $data['title'] }}</h1>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-2xl mb-16">{{ $data['subtitle'] }}</p>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <span class="group relative inline-block h-16 mb-8 w-full md:w-36 bg-(--b-heading) rounded-sm text-(--b-background)">
            <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
              <div class="flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20 rounded-sm">
                <span class="text-base font-semibold uppercase">{{ $data['extra_text'] }}</span>
              </div>
            </div>
          </span>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-2/3 px-4">
        <div class="xl:max-w-4xl xl:ml-auto mb-12 md:mb-6 relative">
          <span class="hidden md:inline-block absolute top-1/2 left-0 p-1">
            <svg width="10" height="16" viewbox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M7.99906 16L9.41406 14.585L3.82906 9L2.74902 8L3.82906 7L9.41406 1.415L7.99906 8.29971e-07L-0.000937716 8L7.99906 16Z" fill="currentColor"></path>
            </svg>
          </span>
          <span class="hidden md:inline-block absolute top-1/2 right-0 p-1">
            <svg width="10" height="16" viewbox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M2.00094 0L0.585938 1.415L6.17094 7L7.25098 8L6.17094 9L0.585938 14.585L2.00094 16L10.0009 8L2.00094 0Z" fill="currentColor"></path>
            </svg>
          </span>
          <div class="max-w-xl xl:max-w-2xl mx-auto bg-(--b-background) rounded-3xl">
            <div class="py-7 px-6 sm:px-18 border-b border-(--b-text)/20">
                <div class="overflow-hidden">
                    <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                        @foreach ($data['testimonials'] as $item)
                        <div class="shrink-0 w-full p-5 snap-start">
                            <div class="flex flex-wrap -mb-2 items-center">
                              @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'w-16 h-16 mb-2 mr-6', 'placeholderClass' => 'w-16 h-16 mb-2 mr-6 size-10 rounded-full'])
                              <div class="mb-2">
                                <h4 class="text-2xl font-medium text-(--b-heading)">{{ $item['name'] }}</h4>
                                <span class="text-xs">{{ $item['role'] }}</span>
                              </div>
                            </div>
                            <div class="pt-10 pb-12">
                              <div class="relative pr-12 mb-16 md:mb-24">
                                <span class="absolute top-0 right-0">
                                  <svg width="29" height="41" viewbox="0 0 29 41" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M22.536 9.016C23.64 9.016 24.576 9.256 25.344 9.736C26.16 10.168 26.832 10.744 27.36 11.464C27.888 12.232 28.248 13.12 28.44 14.128C28.68 15.136 28.8 16.12 28.8 17.08C28.8 19.432 28.176 21.616 26.928 23.632C25.728 25.648 23.856 27.256 21.312 28.456L20.664 27.16C22.056 26.536 23.256 25.624 24.264 24.424C25.32 23.176 25.92 21.88 26.064 20.536C26.256 19.672 26.256 18.856 26.064 18.088C25.104 19.048 23.856 19.528 22.32 19.528C20.832 19.528 19.584 19.072 18.576 18.16C17.568 17.248 17.064 15.952 17.064 14.272C17.064 12.736 17.568 11.488 18.576 10.528C19.632 9.52 20.952 9.016 22.536 9.016ZM8.568 9.016C9.672 9.016 10.608 9.256 11.376 9.736C12.192 10.168 12.864 10.744 13.392 11.464C13.92 12.232 14.28 13.12 14.472 14.128C14.712 15.136 14.832 16.12 14.832 17.08C14.832 19.432 14.208 21.616 12.96 23.632C11.76 25.648 9.888 27.256 7.344 28.456L6.696 27.16C8.088 26.536 9.288 25.624 10.296 24.424C11.352 23.176 11.952 21.88 12.096 20.536C12.288 19.672 12.288 18.856 12.096 18.088C11.136 19.048 9.888 19.528 8.352 19.528C6.864 19.528 5.616 19.072 4.608 18.16C3.6 17.248 3.096 15.952 3.096 14.272C3.096 12.736 3.6 11.488 4.608 10.528C5.664 9.52 6.984 9.016 8.568 9.016Z" fill="currentColor"></path>
                                  </svg>
                                </span>
                                <p class="text-2xl md:text-3xl leading-9">{{ $item['quote'] }}</p>
                              </div>
                            </div>
                        </div>
                        @endforeach
                        </div>
                </div>
            </div>
          </div>
          <div class="md:hidden w-full px-4 mt-12 text-center">
            <span class="inline-block p-1 mr-2">
              <svg width="10" height="16" viewbox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.99906 16L9.41406 14.585L3.82906 9L2.74902 8L3.82906 7L9.41406 1.415L7.99906 8.29971e-07L-0.000937716 8L7.99906 16Z" fill="currentColor"></path>
              </svg>
            </span>
            <span class="inline-block p-1">
              <svg width="10" height="16" viewbox="0 0 10 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2.00094 0L0.585938 1.415L6.17094 7L7.25098 8L6.17094 9L0.585938 14.585L2.00094 16L10.0009 8L2.00094 0Z" fill="currentColor"></path>
              </svg>
            </span>
          </div>
        </div>
        @if ($elements['items'] && filled($data['items']))
        <div class="max-w-xl xl:max-w-2xl mx-auto">
          <div class="flex flex-wrap -mx-3">
            @foreach ($data['items'] as $item)
            <div class="w-full sm:w-1/2 px-3 mb-6 md:mb-0">
              <div class="pt-12 pb-14 px-8 text-center bg-(--b-background) rounded-3xl">
                <div class="flex mb-6 items-center justify-center">
                  <svg class="mr-1" width="22" height="22" viewbox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="currentColor"></path>
                    <defs><rect width="22" height="22" fill="white"></rect></defs>
                  </svg>
                  <svg class="mr-1" width="22" height="22" viewbox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="currentColor"></path>
                    <defs><rect width="22" height="22" fill="white"></rect></defs>
                  </svg>
                  <svg class="mr-1" width="22" height="22" viewbox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="currentColor"></path>
                    <defs><rect width="22" height="22" fill="white"></rect></defs>
                  </svg>
                  <svg class="mr-1" width="22" height="22" viewbox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="currentColor"></path>
                    <defs><rect width="22" height="22" fill="white"></rect></defs>
                  </svg>
                  <svg width="22" height="22" viewbox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="currentColor"></path>
                    <defs><rect width="22" height="22" fill="white"></rect></defs>
                  </svg>
                </div>
                <h5 class="text-2xl font-semibold text-(--b-heading)">{{ $item['title'] }}</h5>
                <span>{{ $item['text'] }}</span>
              </div>
            </div>
            @endforeach
            </div>
        </div>
        @endif
      </div>
      <div class="max-w-4xl mx-auto"></div>
    </div>
  </div>
</div>
