<div class="overflow-x-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap items-center -mx-4 mb-12">
      <div class="w-full md:w-2/3 px-4 mb-4 md:mb-0">
        @if ($elements['badge'] && filled($data['badge']))
        <h2 class="mb-6 max-w-md text-2xl text-(--b-heading) uppercase font-heading">{{ $data['badge'] }}</h2>
        @endif
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <p class="text-lg text-(--b-text)">{{ $data['extra_text'] }}</p>
        @endif
      </div>
      <div class="w-full md:w-1/3 px-4">
        <div class="flex flex-wrap items-center">
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn inline-block w-full md:w-auto mb-4 md:mb-0 md:mr-8 py-3 px-4 text-center font-bold text-xs uppercase font-heading transform'])
            @endif
            @if ($elements['link_2'])
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn-secondary inline-block w-full md:w-auto py-3 px-4 text-center font-bold text-xs uppercase font-heading border transform'])
            @endif
        </div>
      </div>
    </div>
    <ul>
      <li>
        <span class="block p-10 border">
          <div class="flex justify-between">
            <h1 class="text-left text-lg font-heading text-(--b-heading)">{{ $data['title'] }}</h1>
            <span class="inline-block transform text-(--b-accent)">
                <svg width="9" height="17" viewbox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M3.35986 12.1499L3.35986 0.139893L5.4432 0.139893L5.4432 12.1499L8.5682 12.1499L4.40153 16.1399L0.234863 12.1499L3.35986 12.1499Z" fill="currentColor"></path>
                </svg>
              </span>
          </div>
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <div class="overflow-hidden h-0 duration-500">
              <p class="text-left mt-6 md:pr-10 text-(--b-text)">{{ $data['extra_text_2'] }}</p>
          </div>
          @endif
        </span>
      </li>
      <li>
        <span class="block p-10 border">
            <div class="flex justify-between">
              @if ($elements['note'] && filled($data['note']))
              <h1 class="text-left text-lg font-heading text-(--b-heading)">{{ $data['note'] }}</h1>
              @endif
              <span class="inline-block transform text-(--b-accent)">
                  <svg width="9" height="17" viewbox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.35986 12.1499L3.35986 0.139893L5.4432 0.139893L5.4432 12.1499L8.5682 12.1499L4.40153 16.1399L0.234863 12.1499L3.35986 12.1499Z" fill="currentColor"></path>
                  </svg>
                </span>
            </div>
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <div class="overflow-hidden h-0 duration-500">
                <p class="text-left mt-6 md:pr-10 text-(--b-text)">{{ $data['extra_text_3'] }}</p>
            </div>
            @endif
          </span>
      </li>
      <li>
        <span class="block p-10 border">
            <div class="flex justify-between">
              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
              <h1 class="text-left text-lg font-heading text-(--b-heading)">{{ $data['extra_text_4'] }}</h1>
              @endif
              <span class="inline-block transform text-(--b-accent)">
                  <svg width="9" height="17" viewbox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.35986 12.1499L3.35986 0.139893L5.4432 0.139893L5.4432 12.1499L8.5682 12.1499L4.40153 16.1399L0.234863 12.1499L3.35986 12.1499Z" fill="currentColor"></path>
                  </svg>
                </span>
            </div>
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <div class="overflow-hidden h-0 duration-500">
                <p class="text-left mt-6 md:pr-10 text-(--b-text)">{{ $data['extra_text_5'] }}</p>
            </div>
            @endif
          </span>
      </li>
      <li>
        <span class="block p-10 border">
            <div class="flex justify-between">
              @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
              <h1 class="text-left text-lg font-heading text-(--b-heading)">{{ $data['extra_text_6'] }}</h1>
              @endif
              <span class="inline-block transform text-(--b-accent)">
                  <svg width="9" height="17" viewbox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.35986 12.1499L3.35986 0.139893L5.4432 0.139893L5.4432 12.1499L8.5682 12.1499L4.40153 16.1399L0.234863 12.1499L3.35986 12.1499Z" fill="currentColor"></path>
                  </svg>
                </span>
            </div>
            @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
            <div class="overflow-hidden h-0 duration-500">
                <p class="text-left mt-6 md:pr-10 text-(--b-text)">{{ $data['extra_text_7'] }}</p>
            </div>
            @endif
          </span>
      </li>
    </ul>
  </div>
</div>
