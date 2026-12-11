<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-4xl mx-auto text-center mt-16 mb-24">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-lg text-(--b-heading)">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mb-8 mt-2 text-5xl lg:text-6xl text-(--b-heading) font-bold font-heading">{{ $data['title'] }}</h2>
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-full lg:w-auto py-3 px-6 font-semibold'])
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['items'] as $item)
      <div class="w-full sm:w-1/2 lg:w-1/3 flex px-4 mb-8">
        <div class="mr-6">
          <svg class="text-(--b-heading) w-12 h-12" viewbox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M25.6 22.9C25.7 23 25.8 23 26 23H33C33.6 23 34 22.6 34 22C34 21.8 34 21.7 33.9 21.6L30.4 14.6C30.1 14.1 29.5 13.9 29 14.2C28.9 14.3 28.7 14.4 28.6 14.6L25.1 21.6C24.9 22 25.1 22.6 25.6 22.9ZM29.5 17.2L31.4 21H27.6L29.5 17.2ZM18.5 14C16 14 14 16 14 18.5C14 21 16 23 18.5 23C21 23 23 21 23 18.5C23 16 21 14 18.5 14ZM18.5 21C17.1 21 16 19.9 16 18.5C16 17.1 17.1 16 18.5 16C19.9 16 21 17.1 21 18.5C21 19.9 19.9 21 18.5 21ZM22.7 25.3C22.3 24.9 21.7 24.9 21.3 25.3L18.5 28.1L15.7 25.3C15.3 24.9 14.7 24.9 14.3 25.3C13.9 25.7 13.9 26.3 14.3 26.7L17.1 29.5L14.3 32.3C13.9 32.7 13.9 33.3 14.3 33.7C14.7 34.1 15.3 34.1 15.7 33.7L18.5 30.9L21.3 33.7C21.7 34.1 22.3 34.1 22.7 33.7C23.1 33.3 23.1 32.7 22.7 32.3L19.9 29.5L22.7 26.7C23.1 26.3 23.1 25.7 22.7 25.3ZM33 25H26C25.4 25 25 25.4 25 26V33C25 33.6 25.4 34 26 34H33C33.6 34 34 33.6 34 33V26C34 25.4 33.6 25 33 25ZM32 32H27V27H32V32Z" fill="currentColor"></path>
            <circle cx="24" cy="24" r="23.5" stroke="currentColor"></circle>
          </svg>
        </div>
        <div class="w-2/3 mb-4">
          <h3 class="mb-2 text-2xl text-(--b-heading) font-bold font-heading">{{ $item['title'] }}</h3>
          <p class="text-lg text-(--b-heading)">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
