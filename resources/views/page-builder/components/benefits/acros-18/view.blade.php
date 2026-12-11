<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4">
      @if ($elements['image'])
      <div class="w-full xl:w-1/2 px-4 order-last xl:order-first">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block max-w-md h-112 mx-auto rounded-sm object-cover', 'placeholderClass' => 'block max-w-md h-112 mx-auto rounded-sm object-cover w-full'])
      </div>
      @endif
      <div class="w-full xl:w-1/2 px-4 mb-16 xl:mb-0">
        <div class="max-w-md">
          <h2 class="font-heading text-3xl sm:text-4xl mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="leading-7 mb-12">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        <div class="flex flex-wrap -mx-4">
          @foreach ($data['benefits'] as $item)
          <div class="w-full sm:w-1/2 px-4 mb-12">
            <div class="max-w-xs mx-auto lg:mx-0">
              <div class="flex items-center justify-center w-16 h-16 mb-8 bg-(--b-accent)/10 rounded-sm">
                <svg width="20" height="24" viewbox="0 0 20 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M19.468 1.47802C19.342 1.15003 18.858 1.07803 18.636 1.314C17.631 2.199 16.342 2.685 15.001 2.685C13.153 2.685 11.439 1.76498 10.418 0.224016C10.3251 0.084 10.1691 0 10.0011 0C9.83404 0 9.67705 0.084 9.58504 0.222984C8.56105 1.764 6.84702 2.68397 4.99902 2.68397C3.64302 2.68397 2.34102 2.18695 1.33302 1.28395C1.18602 1.15195 0.976024 1.11994 0.795039 1.19995C0.615039 1.27997 0.499023 1.45894 0.499023 1.65595V12.4989C0.499023 18.7429 9.37902 23.7279 9.75702 23.937C9.83202 23.979 9.91602 24 9.99904 24C10.0821 24 10.1661 23.979 10.2411 23.939C10.6191 23.73 19.4991 18.744 19.4991 12.501V1.70095C19.5051 1.626 19.495 1.55002 19.468 1.47802Z" fill="currentColor"></path>
                  <path d="M6.25 11.4167L8.75 13.9167L13.75 8.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </div>
              <h3 class="font-heading text-lg font-medium mb-4 text-(--b-heading)">{{ $item['title'] }}</h3>
              <p class="leading-7">{{ $item['text'] }}</p>
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
