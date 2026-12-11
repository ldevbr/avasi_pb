<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      <div class="mb-8 flex items-center lg:justify-center w-full md:w-1/2 lg:w-1/4 px-4">
        <span class="mr-4 inline-block p-4 rounded-sm bg-(--b-accent)/10">
          <svg class="w-6 h-6 text-(--b-accent)" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor">
            <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
          </svg>
        </span>
        <div>
          <h3 class="text-2xl font-bold text-(--b-heading)">{{ $data['title'] }}</h3>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-(--b-text)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="mb-8 flex items-center lg:justify-center w-full md:w-1/2 lg:w-1/4 px-4">
        <span class="mr-4 inline-block p-4 rounded-sm bg-(--b-accent)/10">
          <svg class="w-6 h-6 text-(--b-accent)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 4v12l-4-2-4 2V4M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
          </svg>
        </span>
        <div>
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="text-2xl font-bold text-(--b-heading)">{{ $data['extra_text'] }}</h3>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="text-(--b-text)">{{ $data['extra_text_2'] }}</p>
          @endif
        </div>
      </div>
      <div class="mb-8 flex items-center lg:justify-center w-full md:w-1/2 lg:w-1/4 px-4">
        <span class="mr-4 inline-block p-4 rounded-sm bg-(--b-accent)/10">
          <svg class="w-6 h-6 text-(--b-accent)" xmlns="http://www.w3.org/2000/svg" fill="none" viewbox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
          </svg>
        </span>
        <div>
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h3 class="text-2xl font-bold text-(--b-heading)">{{ $data['extra_text_3'] }}</h3>
          @endif
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="text-(--b-text)">{{ $data['extra_text_4'] }}</p>
          @endif
        </div>
      </div>
      <div class="mb-8 flex items-center lg:justify-center w-full md:w-1/2 lg:w-1/4 px-4">
        <span class="mr-4 inline-block p-4 rounded-sm bg-(--b-accent)/10">
          <svg class="w-6 h-6 text-(--b-accent)" xmlns="http://www.w3.org/2000/svg" viewbox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"></path>
            <path d="M2 13.692V16a2 2 0 002 2h12a2 2 0 002-2v-2.308A24.974 24.974 0 0110 15c-2.796 0-5.487-.46-8-1.308z"></path>
          </svg>
        </span>
        <div>
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <h3 class="text-2xl font-bold text-(--b-heading)">{{ $data['extra_text_5'] }}</h3>
          @endif
          @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
          <p class="text-(--b-text)">{{ $data['extra_text_6'] }}</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
