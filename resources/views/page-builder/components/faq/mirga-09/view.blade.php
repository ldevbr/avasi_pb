<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <h1 class="text-6xl sm:text-9xl xl:text-9xl font-semibold mb-10 relative max-w-xs sm:max-w-sm md:max-w-xl xl:max-w-2xl font-heading text-(--b-heading)">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="text-(--b-text) text-2xl font-semibold tracking-tight mb-18">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap -m-2 mb-16">
      <div class="w-full md:w-1/2 xl:w-1/3 p-2">
        @foreach ($data['questions'] as $item)
        <div class="bg-(--b-background) rounded-3xl px-10 pt-10 pb-16 mb-4">
          <div class="flex items-start justify-between gap-2">
            <h2 class="text-4xl font-semibold max-w-xs font-heading text-(--b-heading)">{{ $item['question'] }}</h2>
            <span class="text-(--b-accent) hover:text-(--b-accent) transition duration-200">
                <div class="hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewbox="0 0 40 40" fill="none">
                        <circle cx="20" cy="20" r="20" fill="currentColor"></circle>
                        <rect x="15" y="18.7" width="10" height="2.6" rx="1.3" fill="currentColor"></rect>
                    </svg>
                </div>
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewbox="0 0 40 40" fill="none">
                      <circle cx="20" cy="20" r="20" fill="currentColor"></circle>
                      <path d="M23.75 18.75H21.25V16.25C21.25 15.9185 21.1183 15.6005 20.8839 15.3661C20.6495 15.1317 20.3315 15 20 15C19.6685 15 19.3505 15.1317 19.1161 15.3661C18.8817 15.6005 18.75 15.9185 18.75 16.25V18.75H16.25C15.9185 18.75 15.6005 18.8817 15.3661 19.1161C15.1317 19.3505 15 19.6685 15 20C15 20.3315 15.1317 20.6495 15.3661 20.8839C15.6005 21.1183 15.9185 21.25 16.25 21.25H18.75V23.75C18.75 24.0815 18.8817 24.3995 19.1161 24.6339C19.3505 24.8683 19.6685 25 20 25C20.3315 25 20.6495 24.8683 20.8839 24.6339C21.1183 24.3995 21.25 24.0815 21.25 23.75V21.25H23.75C24.0815 21.25 24.3995 21.1183 24.6339 20.8839C24.8683 20.6495 25 20.3315 25 20C25 19.6685 24.8683 19.3505 24.6339 19.1161C24.3995 18.8817 24.0815 18.75 23.75 18.75Z" fill="currentColor"></path>
                    </svg>
                </div>
            </span>
          </div>
          <div class="overflow-hidden max-h-0 duration-500">
            <p class="text-(--b-text) text-lg font-medium tracking-tight max-w-sm mt-6">{{ $item['answer'] }}</p>
          </div>
        </div>
        @endforeach
        </div>
      <div class="w-full md:w-1/2 xl:w-2/3 p-2">
        <div class="flex flex-col h-full">
          @if ($elements['image'])
          <div class="mb-4">
            @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'h-full w-full object-cover rounded-3xl', 'placeholderClass' => 'h-full w-full object-cover rounded-3xl'])
          </div>
          @endif
          <div class="bg-(--b-background) rounded-3xl px-10 pt-10 pb-16 mb-4">
            <div class="flex items-start justify-between gap-2">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <h2 class="text-4xl font-semibold max-w-lg font-heading text-(--b-heading)">{{ $data['extra_text'] }}</h2>
              @endif
              <span class="text-(--b-accent) hover:text-(--b-accent) transition duration-200">
                  <div class="hidden">
                      <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewbox="0 0 40 40" fill="none">
                          <circle cx="20" cy="20" r="20" fill="currentColor"></circle>
                          <rect x="15" y="18.7" width="10" height="2.6" rx="1.3" fill="currentColor"></rect>
                      </svg>
                  </div>
                  <div>
                      <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewbox="0 0 40 40" fill="none">
                        <circle cx="20" cy="20" r="20" fill="currentColor"></circle>
                        <path d="M23.75 18.75H21.25V16.25C21.25 15.9185 21.1183 15.6005 20.8839 15.3661C20.6495 15.1317 20.3315 15 20 15C19.6685 15 19.3505 15.1317 19.1161 15.3661C18.8817 15.6005 18.75 15.9185 18.75 16.25V18.75H16.25C15.9185 18.75 15.6005 18.8817 15.3661 19.1161C15.1317 19.3505 15 19.6685 15 20C15 20.3315 15.1317 20.6495 15.3661 20.8839C15.6005 21.1183 15.9185 21.25 16.25 21.25H18.75V23.75C18.75 24.0815 18.8817 24.3995 19.1161 24.6339C19.3505 24.8683 19.6685 25 20 25C20.3315 25 20.6495 24.8683 20.8839 24.6339C21.1183 24.3995 21.25 24.0815 21.25 23.75V21.25H23.75C24.0815 21.25 24.3995 21.1183 24.6339 20.8839C24.8683 20.6495 25 20.3315 25 20C25 19.6685 24.8683 19.3505 24.6339 19.1161C24.3995 18.8817 24.0815 18.75 23.75 18.75Z" fill="currentColor"></path>
                      </svg>
                  </div>
              </span>
            </div>
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <div class="overflow-hidden max-h-0 duration-500">
              <p class="text-(--b-text) text-lg font-medium tracking-tight max-w-lg mt-6">{{ $data['extra_text_2'] }}</p>
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-lg'])
  </div>
</div>
