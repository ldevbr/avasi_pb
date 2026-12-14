<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['items'] && filled($data['items']))
      <div class="flex flex-wrap -m-8">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/3 p-8">
        <div class="md:max-w-xs mx-auto text-center">
          <div class="flex justify-center mb-6 -m-1">
            <div class="w-auto p-1">
              <svg width="24" height="23" viewbox="0 0 24 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 0L15.708 7.512L24 8.7168L18 14.5656L19.416 22.824L12 18.9264L4.584 22.824L6 14.5656L0 8.7168L8.292 7.512L12 0Z" fill="currentColor"></path>
              </svg>
            </div>
            <div class="w-auto p-1">
              <svg width="24" height="23" viewbox="0 0 24 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 0L15.708 7.512L24 8.7168L18 14.5656L19.416 22.824L12 18.9264L4.584 22.824L6 14.5656L0 8.7168L8.292 7.512L12 0Z" fill="currentColor"></path>
              </svg>
            </div>
            <div class="w-auto p-1">
              <svg width="24" height="23" viewbox="0 0 24 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 0L15.708 7.512L24 8.7168L18 14.5656L19.416 22.824L12 18.9264L4.584 22.824L6 14.5656L0 8.7168L8.292 7.512L12 0Z" fill="currentColor"></path>
              </svg>
            </div>
            <div class="w-auto p-1">
              <svg width="24" height="23" viewbox="0 0 24 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 0L15.708 7.512L24 8.7168L18 14.5656L19.416 22.824L12 18.9264L4.584 22.824L6 14.5656L0 8.7168L8.292 7.512L12 0Z" fill="currentColor"></path>
              </svg>
            </div>
            <div class="w-auto p-1">
              <svg width="24" height="23" viewbox="0 0 24 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 0L15.708 7.512L24 8.7168L18 14.5656L19.416 22.824L12 18.9264L4.584 22.824L6 14.5656L0 8.7168L8.292 7.512L12 0Z" fill="currentColor"></path>
              </svg>
            </div>
          </div>
          <h3 class="pb-heading mb-4 text-(--b-heading)">
            <span class="pb-heading">{{ $item['title'] }}</span>
            </h3><h3 class="pb-heading text-(--b-heading)">
              </h3><p class="text-(--b-text)">{{ $item['text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
      @endif
  </div>
</div>
