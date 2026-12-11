<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="max-w-6xl mb-16">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-lg font-extrabold text-(--b-accent)">{{ $data['badge'] }}</span>
      @endif
      <h1 class="text-3xl md:text-4xl font-extrabold font-heading mt-4 mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-xl font-extrabold leading-8">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full lg:w-1/2 px-4 mb-14 lg:mb-0">
        <div class="max-w-md">
          @foreach ($data['benefits'] as $item)
          <div class="md:flex items-start mb-12">
            <div class="shrink-0 flex items-center justify-center w-18 h-18 bg-(--b-background) rounded-full border-3 border-(--b-accent) shadow-md">
              <svg width="32" height="32" viewbox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                <g clip-path="url(#clip0_277_26293)">
                  <path d="M22.6667 28.84H6.66667C5.6058 28.84 4.58839 28.4185 3.83824 27.6684C3.08809 26.9182 2.66667 25.9008 2.66667 24.84V14.1733C2.66667 13.8197 2.52619 13.4805 2.27614 13.2305C2.02609 12.9804 1.68696 12.84 1.33333 12.84C0.979711 12.84 0.640573 12.9804 0.390524 13.2305C0.140476 13.4805 0 13.8197 0 14.1733L0 24.84C0 26.6081 0.702379 28.3038 1.95262 29.554C3.20286 30.8043 4.89856 31.5066 6.66667 31.5066H22.6667C23.0203 31.5066 23.3594 31.3662 23.6095 31.1161C23.8595 30.8661 24 30.5269 24 30.1733C24 29.8197 23.8595 29.4805 23.6095 29.2305C23.3594 28.9804 23.0203 28.84 22.6667 28.84ZM28 4.83997H9.33333C8.27247 4.83997 7.25505 5.26139 6.50491 6.01154C5.75476 6.76168 5.33333 7.7791 5.33333 8.83997V22.1733C5.33333 23.2342 5.75476 24.2516 6.50491 25.0017C7.25505 25.7519 8.27247 26.1733 9.33333 26.1733H28C29.0609 26.1733 30.0783 25.7519 30.8284 25.0017C31.5786 24.2516 32 23.2342 32 22.1733V8.83997C32 7.7791 31.5786 6.76168 30.8284 6.01154C30.0783 5.26139 29.0609 4.83997 28 4.83997V4.83997ZM27.4533 7.50663L19.6133 15.3466C19.4894 15.4716 19.3419 15.5708 19.1794 15.6385C19.017 15.7062 18.8427 15.741 18.6667 15.741C18.4907 15.741 18.3164 15.7062 18.1539 15.6385C17.9914 15.5708 17.844 15.4716 17.72 15.3466L9.88 7.50663H27.4533ZM29.3333 22.1733C29.3333 22.5269 29.1929 22.8661 28.9428 23.1161C28.6928 23.3662 28.3536 23.5066 28 23.5066H9.33333C8.97971 23.5066 8.64057 23.3662 8.39052 23.1161C8.14048 22.8661 8 22.5269 8 22.1733V9.3333L15.84 17.1733C16.59 17.9224 17.6067 18.3431 18.6667 18.3431C19.7267 18.3431 20.7433 17.9224 21.4933 17.1733L29.3333 9.3333V22.1733Z" fill="currentColor"></path>
                </g>
              </svg>
            </div>
            <div class="mt-8 md:mt-0 md:ml-8">
              <h4 class="text-2xl font-extrabold mb-4 text-(--b-heading)">{{ $item['title'] }}</h4>
              <p class="text-lg font-extrabold leading-8">{{ $item['text'] }}</p>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @if ($elements['image'])
      <div class="w-full lg:w-1/2 px-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block mx-auto w-full h-156 object-cover border-3 border-(--b-accent) rounded-2xl shadow-lg', 'placeholderClass' => 'block mx-auto w-full h-156 object-cover border-3 border-(--b-accent) rounded-2xl shadow-lg'])
      </div>
      @endif
    </div>
  </div>
</div>
