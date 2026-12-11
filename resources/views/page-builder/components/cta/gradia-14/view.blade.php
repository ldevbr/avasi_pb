<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center -m-6">
      <div class="w-full md:w-1/2 p-6">
        <div class="md:max-w-md">
          <h2 class="mb-6 font-heading font-bold text-4xl sm:text-5xl text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-9 text-base text-(--b-heading)">{{ $data['subtitle'] }}</p>
          @endif
          <div class="flex flex-wrap -m-2">
            <div class="w-full md:w-auto p-2">
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn px-9 py-3.5 font-heading font-bold w-full lg:w-auto text-base'])
            </div>
            @if ($elements['secondary_button'])
            <div class="w-full md:w-auto p-2">
              @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary px-9 py-3.5 font-heading font-bold w-full lg:w-auto text-base border'])
            </div>
            @endif
          </div>
        </div>
      </div>
      @if ($elements['items'] && filled($data['items']))
      <div class="w-full md:w-1/2 p-6">
        <div class="flex flex-wrap mx-auto divide-y md:max-w-md">
          @foreach ($data['items'] as $item)
          <div class="w-full py-5">
            <div class="flex flex-wrap items-center -m-2.5">
              <div class="w-auto p-2.5 self-start"></div>
              <div class="flex-1 p-2.5"><span class="group">
                  <h3 class="mb-1 font-heading font-bold text-lg text-(--b-heading) group-hover:underline">{{ $item['title'] }}</h3>
                  <p class="text-sm text-(--b-heading)">{{ $item['text'] }}</p></span></div>
              <div class="w-auto p-2.5"><span>
                  <svg class="relative top-1" width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6.75 3.75L12 9L6.75 14.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg></span></div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
