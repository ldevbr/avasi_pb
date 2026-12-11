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
          <div class="pl-20 max-w-lg xl:max-w-none relative">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'img-fluid w-full h-67 border-2 border-(--b-text)/20 rounded-md shadow-sm', 'placeholderClass' => 'img-fluid w-full h-67 border-2 border-(--b-text)/20 rounded-md shadow-sm'])
          </div>
        </div>
        @endif
      </div>
    </div>
  </div>
  <div class="pt-10 border-t-2 border-(--b-text)/20">
    <div class="container px-4 mx-auto">
      <div class="max-w-xs md:max-w-xl xl:max-w-7xl mx-auto">
        <div class="flex flex-wrap items-center -mx-2 -mb-12">
          @foreach ($data['benefits'] as $item)
          <div class="w-full md:w-1/2 xl:w-1/4 px-2 mb-12">
            <div class="flex items-center">
              <span class="inline-flex w-12 h-12 items-center justify-center rounded-full border-2 border-(--b-text)/20 shadow-sm">
                <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M21.5 15.5C21.78 15.5 22 15.72 22 16V17C22 18.66 20.66 20 19 20C19 18.35 17.65 17 16 17C14.35 17 13 18.35 13 20H11C11 18.35 9.65 17 8 17C6.35 17 5 18.35 5 20C3.34 20 2 18.66 2 17V15C2 14.45 2.45 14 3 14H12.5C13.88 14 15 12.88 15 11.5V6C15 5.45 15.45 5 16 5H16.84C17.56 5 18.22 5.39 18.58 6.01L19.22 7.13C19.31 7.29 19.19 7.5 19 7.5C17.62 7.5 16.5 8.62 16.5 10V13C16.5 14.38 17.62 15.5 19 15.5H21.5Z" fill="currentColor"></path>
                  <path d="M8 22C9.10457 22 10 21.1046 10 20C10 18.8954 9.10457 18 8 18C6.89543 18 6 18.8954 6 20C6 21.1046 6.89543 22 8 22Z" fill="currentColor"></path>
                  <path d="M16 22C17.1046 22 18 21.1046 18 20C18 18.8954 17.1046 18 16 18C14.8954 18 14 18.8954 14 20C14 21.1046 14.8954 22 16 22Z" fill="currentColor"></path>
                  <path d="M22 12.53V14H19C18.45 14 18 13.55 18 13V10C18 9.45 18.45 9 19 9H20.29L21.74 11.54C21.91 11.84 22 12.18 22 12.53Z" fill="currentColor"></path>
                  <path d="M13.08 2H5.69C3.65 2 2 3.65 2 5.69V12.07C2 12.62 2.45 13.07 3 13.07H12.15C13.17 13.07 14 12.24 14 11.22V2.92C14 2.41 13.59 2 13.08 2ZM10.07 7.07L7.98 9.09C7.83 9.23 7.64 9.3 7.46 9.3C7.27 9.3 7.08 9.23 6.94 9.09L5.93 8.13C5.63 7.84 5.62 7.36 5.91 7.06C6.19 6.76 6.67 6.76 6.97 7.04L7.46 7.51L9.03 5.99C9.33 5.7 9.8 5.71 10.09 6.01C10.38 6.31 10.37 6.78 10.07 7.07Z" fill="currentColor"></path>
                </svg>
              </span>
              <div class="ml-4">
                <h4 class="text-xl font-black mb-1 text-(--b-heading)">{{ $item['title'] }}</h4>
                <span class="text-lg font-bold">{{ $item['text'] }}</span>
              </div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
