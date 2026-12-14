<div class="overflow-x-clip">
  <div class="pb-container">
    <h1 class="pb-title mb-12 text-center text-(--b-heading)">{{ $data['title'] }} <span class="pb-card bg-(--b-accent)/10 px-4 py-1">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead text-(--b-text) mb-16 md:mb-32 text-center">{{ $data['subtitle'] }}</p>
    @endif
    <div class="flex flex-wrap -m-3">
      @foreach ($data['questions'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-3">
        <div class="pb-card bg-(--b-background) px-10 pt-10 pb-16 h-full">
          <div class="mb-4">
            <span class="text-(--b-accent) hover:text-(--b-accent) transition duration-200">
                <div>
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
          <h6 class="pb-heading mb-6 max-w-xs text-(--b-heading)">{{ $item['question'] }}</h6>
          <div class="duration-500">
              <p class="text-(--b-text) max-w-sm">{{ $item['answer'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
