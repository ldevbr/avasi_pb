<div class="overflow-x-clip">
  <div class="container px-4 mx-auto mb-10">
    <div class="max-w-xl xl:max-w-6xl mx-auto">
      <div class="flex flex-wrap -mx-4 mb-12">
        <div class="w-full xl:w-1/2 px-4 mb-16 xl:mb-0">
          <div class="sm:pl-20 xl:pl-0 max-w-xl">
            <h2 class="font-heading text-4xl font-black mb-8 text-(--b-heading)">{{ $data['title'] }}</h2>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="max-w-md text-lg font-bold">{{ $data['subtitle'] }}</p>
            @endif
          </div>
        </div>
        @if ($elements['image'])
        <div class="w-full xl:w-1/2 px-4">
          <div class="pl-20 relative">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'img-fluid w-full h-67 border-2 border-(--b-text)/20 rounded-md shadow-sm', 'placeholderClass' => 'img-fluid w-full h-67 border-2 border-(--b-text)/20 rounded-md shadow-sm'])
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
  <div class="py-6 bg-(--b-accent) border-t-2 border-(--b-button-text)/20">
    <div class="container px-4 mx-auto">
      <div class="max-w-xl xl:max-w-6xl mx-auto">
        <div class="px-6 bg-(--b-background) border-2 border-(--b-text)/20 rounded-md shadow-sm">
          <div class="flex flex-wrap items-center justify-between -mx-3">
            @foreach ($data['benefits'] as $item)
            <div class="w-full md:w-1/2 xl:w-auto px-3">
              <div class="flex py-5 items-center">
                <span class="inline-block mr-3">
                  <svg width="32" height="32" viewbox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M28.6667 20.6667C29.04 20.6667 29.3333 20.9601 29.3333 21.3334V22.6667C29.3333 24.8801 27.5467 26.6667 25.3333 26.6667C25.3333 24.4667 23.5333 22.6667 21.3333 22.6667C19.1333 22.6667 17.3333 24.4667 17.3333 26.6667H14.6667C14.6667 24.4667 12.8667 22.6667 10.6667 22.6667C8.46667 22.6667 6.66667 24.4667 6.66667 26.6667C4.45333 26.6667 2.66667 24.8801 2.66667 22.6667V20.0001C2.66667 19.2667 3.26667 18.6667 4 18.6667H16.6667C18.5067 18.6667 20 17.1734 20 15.3334V8.00008C20 7.26675 20.6 6.66675 21.3333 6.66675H22.4533C23.4133 6.66675 24.2933 7.18675 24.7733 8.01342L25.6267 9.50675C25.7467 9.72008 25.5867 10.0001 25.3333 10.0001C23.4933 10.0001 22 11.4934 22 13.3334V17.3334C22 19.1734 23.4933 20.6667 25.3333 20.6667H28.6667Z" fill="currentColor"></path>
                    <path d="M10.6667 29.3333C12.1394 29.3333 13.3333 28.1394 13.3333 26.6667C13.3333 25.1939 12.1394 24 10.6667 24C9.19391 24 8 25.1939 8 26.6667C8 28.1394 9.19391 29.3333 10.6667 29.3333Z" fill="currentColor"></path>
                    <path d="M21.3333 29.3333C22.8061 29.3333 24 28.1394 24 26.6667C24 25.1939 22.8061 24 21.3333 24C19.8606 24 18.6667 25.1939 18.6667 26.6667C18.6667 28.1394 19.8606 29.3333 21.3333 29.3333Z" fill="currentColor"></path>
                    <path d="M29.3333 16.7067V18.6667H25.3333C24.6 18.6667 24 18.0667 24 17.3333V13.3333C24 12.6 24.6 12 25.3333 12H27.0533L28.9867 15.3867C29.2133 15.7867 29.3333 16.24 29.3333 16.7067Z" fill="currentColor"></path>
                    <path d="M17.44 2.66675H7.58667C4.86667 2.66675 2.66667 4.86675 2.66667 7.58675V16.0934C2.66667 16.8267 3.26667 17.4267 4 17.4267H16.2C17.56 17.4267 18.6667 16.3201 18.6667 14.9601V3.89341C18.6667 3.21341 18.12 2.66675 17.44 2.66675ZM13.4267 9.42675L10.64 12.1201C10.44 12.3067 10.1867 12.4001 9.94667 12.4001C9.69334 12.4001 9.44 12.3067 9.25333 12.1201L7.90667 10.8401C7.50667 10.4534 7.49333 9.81341 7.88 9.41341C8.25333 9.01341 8.89333 9.01341 9.29333 9.38675L9.94667 10.0134L12.04 7.98675C12.44 7.60008 13.0667 7.61341 13.4533 8.01341C13.84 8.41341 13.8267 9.04008 13.4267 9.42675Z" fill="currentColor"></path>
                  </svg>
                </span>
                <h4 class="font-bold text-(--b-heading)">{{ $item['title'] }}</h4>
              </div>
            </div>
            @endforeach
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
