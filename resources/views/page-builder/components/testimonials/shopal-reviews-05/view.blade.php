<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-6xl mx-auto">
      <div class="flex flex-wrap items-center -mx-4">
        @if ($elements['image'])
        <div class="w-full md:w-1/2 px-4 mb-6 md:mb-0">
          <div class="relative py-16 lg:pl-20">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'relative img-fluid h-80 sm:h-100 border-2 border-(--b-text)/20 shadow-sm rounded-md object-cover', 'placeholderClass' => 'relative img-fluid h-80 sm:h-100 border-2 border-(--b-text)/20 shadow-sm rounded-md object-cover w-full'])
          </div>
        </div>
        @endif
        <div class="w-full md:w-1/2 px-4">
          <div class="max-w-lg mx-auto">
            <svg width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M30.0001 11.6667L25.0001 11.6667L21.6667 18.3334L21.6667 28.3334L31.6667 28.3334L31.6667 18.3334L26.6667 18.3334L30.0001 11.6667ZM16.6667 11.6667L11.6667 11.6667L8.33341 18.3334L8.33341 28.3334L18.3334 28.3334L18.3334 18.3334L13.3334 18.3334L16.6667 11.6667Z" fill="black"></path>
              <defs><rect width="40" height="40" fill="white" transform="translate(40 40) rotate(-180)"></rect></defs>
            </svg>
            <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black mt-7 mb-6 text-(--b-heading)">{{ $data['title'] }}</h3>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <p class="text-lg font-bold mb-10">{{ $data['subtitle'] }}</p>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h5 class="text-xl font-black mb-1 text-(--b-heading)">{{ $data['extra_text'] }}</h5>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="font-bold">{{ $data['extra_text_2'] }}</span>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
