<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="flex items-center mb-12">
      <span class="font-heading text-xl">04</span>
      <div class="mx-4 rounded-full bg-(--b-surface) h-1 w-1"></div>
      @if ($elements['extra_text'] && filled($data['extra_text']))
      <span>{{ $data['extra_text'] }}</span>
      @endif
    </div>
    <h1 class="pb-title max-w-2xl mb-24 text-(--b-heading)">{{ $data['title'] }}</h1>
    <div class="flex flex-wrap -mx-4 mb-20">
      <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
        @foreach ($data['questions'] as $item)
        <div class="pb-card block w-full px-8 sm:px-14 pb-12 pt-16 sm:pt-12 mb-8 text-left bg-(--b-background) relative">
          <span class="absolute top-0 right-0 m-8">
            <svg class="shrink-0" width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="20" cy="20" r="18.75" fill="white" stroke="currentColor" stroke-width="2.5"></circle>
                <path d="M26.6344 18.6471H21.5375V13.3658C21.5375 12.6096 20.925 11.9971 20.1687 11.9971C19.4125 11.9971 18.8 12.6096 18.8 13.3658V18.6471H13.3625C12.6125 18.6471 12 19.2596 12 20.0158C12 20.7721 12.6125 21.3846 13.3687 21.3846H18.8063V26.6346C18.8063 27.3908 19.4188 28.0033 20.175 28.0033C20.9313 28.0033 21.5437 27.3908 21.5437 26.6346V21.3846H26.6406C27.3969 21.3846 28.0094 20.7721 28.0094 20.0158C28 19.2596 27.3906 18.6471 26.6344 18.6471Z" fill="currentColor"></path>
                <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
              </svg>
              <svg class="shrink-0" width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="20" cy="20" r="18.75" fill="white" stroke="currentColor" stroke-width="2.5"></circle>
                  <path d="M26.6344 18.647H21.5375H20.0683C19.0459 18.647 20.1541 18.6475 19.3978 18.6475C18.6416 18.6475 18.0664 18.6478 18.8063 18.647L18.8 18.647H13.3625C12.6125 18.647 12 19.2595 12 20.0158C12 20.772 12.6125 21.3846 13.3687 21.3846H18.8063L18.5 20.5005C18.5 21.2567 18.05 21.3846 18.8063 21.3846C19.5625 21.3846 18.5 21.3846 17 21.3846H21.5437H26.6406C27.3969 21.3846 28.0094 20.772 28.0094 20.0158C28 19.2595 27.3906 18.647 26.6344 18.647Z" fill="currentColor"></path>
                  <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
              </svg>
          </span>
          <span class="text-sm text-(--b-text)">{{ $item['extra_text'] }}</span>
          <h4 class="pb-heading mt-2 text-(--b-heading)">{{ $item['question'] }}</h4>
          <div class="duration-500">
              <p class="mt-14 max-w-sm">{{ $item['answer'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
      @if ($elements['items'] && filled($data['items']))
      <div class="w-full lg:w-1/2 px-4">
        @foreach ($data['items'] as $item)
        <div class="pb-card block w-full px-8 sm:px-14 pb-12 pt-16 sm:pt-12 mb-8 text-left bg-(--b-background) relative">
          <span class="absolute top-0 right-0 m-8">
            <svg class="shrink-0" width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="20" cy="20" r="18.75" fill="white" stroke="currentColor" stroke-width="2.5"></circle>
                <path d="M26.6344 18.6471H21.5375V13.3658C21.5375 12.6096 20.925 11.9971 20.1687 11.9971C19.4125 11.9971 18.8 12.6096 18.8 13.3658V18.6471H13.3625C12.6125 18.6471 12 19.2596 12 20.0158C12 20.7721 12.6125 21.3846 13.3687 21.3846H18.8063V26.6346C18.8063 27.3908 19.4188 28.0033 20.175 28.0033C20.9313 28.0033 21.5437 27.3908 21.5437 26.6346V21.3846H26.6406C27.3969 21.3846 28.0094 20.7721 28.0094 20.0158C28 19.2596 27.3906 18.6471 26.6344 18.6471Z" fill="currentColor"></path>
                <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
              </svg>
              <svg class="shrink-0" width="40" height="40" viewbox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="20" cy="20" r="18.75" fill="white" stroke="currentColor" stroke-width="2.5"></circle>
                  <path d="M26.6344 18.647H21.5375H20.0683C19.0459 18.647 20.1541 18.6475 19.3978 18.6475C18.6416 18.6475 18.0664 18.6478 18.8063 18.647L18.8 18.647H13.3625C12.6125 18.647 12 19.2595 12 20.0158C12 20.772 12.6125 21.3846 13.3687 21.3846H18.8063L18.5 20.5005C18.5 21.2567 18.05 21.3846 18.8063 21.3846C19.5625 21.3846 18.5 21.3846 17 21.3846H21.5437H26.6406C27.3969 21.3846 28.0094 20.772 28.0094 20.0158C28 19.2595 27.3906 18.647 26.6344 18.647Z" fill="currentColor"></path>
                  <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
              </svg>
          </span>
          <span class="pb-heading text-(--b-text)">{{ $item['title'] }}</span>
          <h4 class="mt-2 text-(--b-heading)">{{ $item['text'] }}</h4>
          <div class="duration-500">
            <p class="mt-14 max-w-sm">{{ $item['extra_text'] }}</p>
        </div>
        </div>
        @endforeach
        </div>
      @endif
    </div>
    <div class="text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full sm:w-auto mb-4 sm:mb-0 sm:mr-6'])
      @if ($elements['secondary_button'])
      @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn w-full sm:w-auto'])
      @endif
    </div>
  </div>
</div>
