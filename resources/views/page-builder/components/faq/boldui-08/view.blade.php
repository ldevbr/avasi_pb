<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    @if ($elements['extra_text'] && filled($data['extra_text']))
    <div class="max-w-md mb-16">
      <h2 class="text-2xl text-(--b-heading) uppercase font-heading">{{ $data['extra_text'] }}</h2>
    </div>
    @endif
    <div class="relative z-10 flex flex-wrap -mx-4 mb-12">
      @if ($elements['link'])
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4">
        @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'relative h-32 flex items-center justify-center'])
      </div>
      @endif
      @if ($elements['link_2'])
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4">
        @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'relative h-32 flex items-center justify-center'])
      </div>
      @endif
      @if ($elements['link_3'])
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4">
        @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'relative h-32 flex items-center justify-center'])
      </div>
      @endif
      @if ($elements['link_4'])
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4">
        @include('page-builder.partials.button', ['button' => $data['link_4'], 'class' => 'relative h-32 flex items-center justify-center'])
      </div>
      @endif
      @if ($elements['link_5'])
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4">
        @include('page-builder.partials.button', ['button' => $data['link_5'], 'class' => 'relative h-32 flex items-center justify-center'])
      </div>
      @endif
      @if ($elements['link_6'])
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4">
        @include('page-builder.partials.button', ['button' => $data['link_6'], 'class' => 'relative h-32 flex items-center justify-center'])
      </div>
      @endif
    </div>
    <div class="relative">
      <ul class="relative">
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
</div>
