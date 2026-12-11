<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/4 px-4 mb-12 lg:mb-0">
        <div class="flex items-center">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="font-heading text-xl">{{ $data['badge'] }}</span>
          @endif
          <div class="mx-4 rounded-full bg-(--b-surface) h-1 w-1"></div>
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <span class="font-heading text-xl">{{ $data['extra_text'] }}</span>
          @endif
        </div>
      </div>
      <div class="w-full lg:w-3/4 px-4">
        <h1 class="font-heading text-4xl mb-6 text-(--b-heading)">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="max-w-2xl font-light mb-12 tracking-tight">{{ $data['subtitle'] }}</p>
        @endif
        @if ($elements['items'] && filled($data['items']))
        <div class="pb-16 mb-10 border-b border-(--b-text)/20">
          @foreach ($data['items'] as $item)
          <div class="flex max-w-max px-10 py-2 mb-2 border border-(--b-text)/20 rounded-lg">
            <svg width="28" height="28" viewbox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle opacity="0.1" cx="14" cy="14" r="14" fill="currentColor"></circle><circle cx="14" cy="14" r="2" fill="currentColor"></circle></svg>
            <span class="ml-6 sm:text-lg">{{ $item['text'] }}</span>
          </div>
          @endforeach
          </div>
        @endif
        <div>
          <div class="mb-24 sm:mb-32">
            <span class="w-full text-left pb-6 mb-10 border-b border-(--b-text)/20">
                <div class="flex items-center justify-between">
                    @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                    <h2 class="font-heading text-2xl sm:text-3xl md:text-4xl mr-2 text-(--b-heading)">{{ $data['extra_text_2'] }}</h2>
                    @endif
                    <svg class="shrink-0" width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <circle cx="20" cy="20" r="18.75" fill="white" stroke="currentColor" stroke-width="2.5"></circle>
                      <path d="M26.6344 18.6471H21.5375V13.3658C21.5375 12.6096 20.925 11.9971 20.1687 11.9971C19.4125 11.9971 18.8 12.6096 18.8 13.3658V18.6471H13.3625C12.6125 18.6471 12 19.2596 12 20.0158C12 20.7721 12.6125 21.3846 13.3687 21.3846H18.8063V26.6346C18.8063 27.3908 19.4188 28.0033 20.175 28.0033C20.9313 28.0033 21.5437 27.3908 21.5437 26.6346V21.3846H26.6406C27.3969 21.3846 28.0094 20.7721 28.0094 20.0158C28 19.2596 27.3906 18.6471 26.6344 18.6471Z" fill="currentColor"></path>
                      <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
                    </svg>
                    <svg class="hidden shrink-0" width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="20" cy="20" r="18.75" fill="white" stroke="currentColor" stroke-width="2.5"></circle>
                        <path d="M26.6344 18.647H21.5375H20.0683C19.0459 18.647 20.1541 18.6475 19.3978 18.6475C18.6416 18.6475 18.0664 18.6478 18.8063 18.647L18.8 18.647H13.3625C12.6125 18.647 12 19.2595 12 20.0158C12 20.772 12.6125 21.3846 13.3687 21.3846H18.8063L18.5 20.5005C18.5 21.2567 18.05 21.3846 18.8063 21.3846C19.5625 21.3846 18.5 21.3846 17 21.3846H21.5437H26.6406C27.3969 21.3846 28.0094 20.772 28.0094 20.0158C28 19.2595 27.3906 18.647 26.6344 18.647Z" fill="currentColor"></path>
                        <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
                    </svg>
                </div>
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <div class="overflow-hidden h-0 duration-500">
                    <p class="mt-5 text-xl">{{ $data['extra_text_3'] }}</p>
                </div>
                @endif
            </span>
            <span class="w-full text-left pb-6 mb-10 border-b border-(--b-text)/20">
                <div class="flex items-center justify-between">
                    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                    <h2 class="font-heading text-2xl sm:text-3xl md:text-4xl mr-2 text-(--b-heading)">{{ $data['extra_text_4'] }}</h2>
                    @endif
                    <svg class="shrink-0" width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="20" cy="20" r="18.75" fill="white" stroke="currentColor" stroke-width="2.5"></circle>
                        <path d="M26.6344 18.6471H21.5375V13.3658C21.5375 12.6096 20.925 11.9971 20.1687 11.9971C19.4125 11.9971 18.8 12.6096 18.8 13.3658V18.6471H13.3625C12.6125 18.6471 12 19.2596 12 20.0158C12 20.7721 12.6125 21.3846 13.3687 21.3846H18.8063V26.6346C18.8063 27.3908 19.4188 28.0033 20.175 28.0033C20.9313 28.0033 21.5437 27.3908 21.5437 26.6346V21.3846H26.6406C27.3969 21.3846 28.0094 20.7721 28.0094 20.0158C28 19.2596 27.3906 18.6471 26.6344 18.6471Z" fill="currentColor"></path>
                        <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
                      </svg>
                      <svg class="hidden shrink-0" width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <circle cx="20" cy="20" r="18.75" fill="white" stroke="currentColor" stroke-width="2.5"></circle>
                          <path d="M26.6344 18.647H21.5375H20.0683C19.0459 18.647 20.1541 18.6475 19.3978 18.6475C18.6416 18.6475 18.0664 18.6478 18.8063 18.647L18.8 18.647H13.3625C12.6125 18.647 12 19.2595 12 20.0158C12 20.772 12.6125 21.3846 13.3687 21.3846H18.8063L18.5 20.5005C18.5 21.2567 18.05 21.3846 18.8063 21.3846C19.5625 21.3846 18.5 21.3846 17 21.3846H21.5437H26.6406C27.3969 21.3846 28.0094 20.772 28.0094 20.0158C28 19.2595 27.3906 18.647 26.6344 18.647Z" fill="currentColor"></path>
                          <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
                      </svg>
                </div>
                @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                <div class="overflow-hidden h-0 duration-500">
                    <p class="mt-5 text-xl">{{ $data['extra_text_5'] }}</p>
                </div>
                @endif
            </span>
            <span class="w-full text-left pb-6 mb-10 border-b border-(--b-text)/20">
                <div class="flex items-center justify-between">
                    @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                    <h2 class="font-heading text-2xl sm:text-3xl md:text-4xl mr-2 text-(--b-heading)">{{ $data['extra_text_6'] }}</h2>
                    @endif
                    <svg class="shrink-0" width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="20" cy="20" r="18.75" fill="white" stroke="currentColor" stroke-width="2.5"></circle>
                        <path d="M26.6344 18.6471H21.5375V13.3658C21.5375 12.6096 20.925 11.9971 20.1687 11.9971C19.4125 11.9971 18.8 12.6096 18.8 13.3658V18.6471H13.3625C12.6125 18.6471 12 19.2596 12 20.0158C12 20.7721 12.6125 21.3846 13.3687 21.3846H18.8063V26.6346C18.8063 27.3908 19.4188 28.0033 20.175 28.0033C20.9313 28.0033 21.5437 27.3908 21.5437 26.6346V21.3846H26.6406C27.3969 21.3846 28.0094 20.7721 28.0094 20.0158C28 19.2596 27.3906 18.6471 26.6344 18.6471Z" fill="currentColor"></path>
                        <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
                      </svg>
                      <svg class="hidden shrink-0" width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <circle cx="20" cy="20" r="18.75" fill="white" stroke="currentColor" stroke-width="2.5"></circle>
                          <path d="M26.6344 18.647H21.5375H20.0683C19.0459 18.647 20.1541 18.6475 19.3978 18.6475C18.6416 18.6475 18.0664 18.6478 18.8063 18.647L18.8 18.647H13.3625C12.6125 18.647 12 19.2595 12 20.0158C12 20.772 12.6125 21.3846 13.3687 21.3846H18.8063L18.5 20.5005C18.5 21.2567 18.05 21.3846 18.8063 21.3846C19.5625 21.3846 18.5 21.3846 17 21.3846H21.5437H26.6406C27.3969 21.3846 28.0094 20.772 28.0094 20.0158C28 19.2595 27.3906 18.647 26.6344 18.647Z" fill="currentColor"></path>
                          <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
                      </svg>
                </div>
                @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                <div class="overflow-hidden h-0 duration-500">
                    <p class="mt-5 text-xl">{{ $data['extra_text_7'] }}</p>
                </div>
                @endif
            </span>
            <span class="w-full text-left pb-6 border-b border-(--b-text)/20">
                <div class="flex items-center justify-between">
                    @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
                    <h2 class="font-heading text-2xl sm:text-3xl md:text-4xl mr-2 text-(--b-heading)">{{ $data['extra_text_8'] }}</h2>
                    @endif
                    <svg class="shrink-0" width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="20" cy="20" r="18.75" fill="white" stroke="currentColor" stroke-width="2.5"></circle>
                        <path d="M26.6344 18.6471H21.5375V13.3658C21.5375 12.6096 20.925 11.9971 20.1687 11.9971C19.4125 11.9971 18.8 12.6096 18.8 13.3658V18.6471H13.3625C12.6125 18.6471 12 19.2596 12 20.0158C12 20.7721 12.6125 21.3846 13.3687 21.3846H18.8063V26.6346C18.8063 27.3908 19.4188 28.0033 20.175 28.0033C20.9313 28.0033 21.5437 27.3908 21.5437 26.6346V21.3846H26.6406C27.3969 21.3846 28.0094 20.7721 28.0094 20.0158C28 19.2596 27.3906 18.6471 26.6344 18.6471Z" fill="currentColor"></path>
                        <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
                      </svg>
                      <svg class="hidden shrink-0" width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <circle cx="20" cy="20" r="18.75" fill="white" stroke="currentColor" stroke-width="2.5"></circle>
                          <path d="M26.6344 18.647H21.5375H20.0683C19.0459 18.647 20.1541 18.6475 19.3978 18.6475C18.6416 18.6475 18.0664 18.6478 18.8063 18.647L18.8 18.647H13.3625C12.6125 18.647 12 19.2595 12 20.0158C12 20.772 12.6125 21.3846 13.3687 21.3846H18.8063L18.5 20.5005C18.5 21.2567 18.05 21.3846 18.8063 21.3846C19.5625 21.3846 18.5 21.3846 17 21.3846H21.5437H26.6406C27.3969 21.3846 28.0094 20.772 28.0094 20.0158C28 19.2595 27.3906 18.647 26.6344 18.647Z" fill="currentColor"></path>
                          <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
                      </svg>
                </div>
                @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
                <div class="overflow-hidden h-0 duration-500">
                    <p class="mt-5 text-xl">{{ $data['extra_text_9'] }}</p>
                </div>
                @endif
            </span>
          </div>
          <div class="lg:ml-20">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-full sm:w-auto px-7 py-4 mb-4 sm:mb-0 sm:mr-6 text-center font-medium border'])
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn inline-block w-full sm:w-auto px-7 py-4 text-center font-medium'])
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
