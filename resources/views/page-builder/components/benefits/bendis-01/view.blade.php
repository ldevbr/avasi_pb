<div class="overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-12 text-(--b-heading)">{{ $data['title'] }}</h2>
      <div class="flex flex-wrap -mx-4">
      @foreach ($data['benefits'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-12 lg:mb-20">
        <div class="flex">
          <span class="shrink-0 mr-8">
            <svg class="text-(--b-accent) h-10 w-10" viewbox="0 0 38 38" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
              <path d="M19 -0.0633545L0 18.6833L19 37.43L38 18.6833L19 -0.0633545ZM4.47783 18.6833L19 4.35477L25.1418 10.4146L22.9026 12.6239L19 8.77429L8.95708 18.6833L12.8582 22.5339L10.6191 24.7432L4.47783 18.6833ZM24.5665 18.6833L19 24.177L13.4349 18.6833L19 13.1924L24.5665 18.6833ZM12.8582 26.9525L15.0974 24.7432L19 28.5923L29.0444 18.6833L25.1418 14.8327L27.3809 12.6235L33.5222 18.6833L19 33.0119L12.8582 26.9525Z"></path>
            </svg>
          </span>
          <div>
            <h3 class="pb-heading mb-4 uppercase text-(--b-accent)">{{ $item['title'] }}</h3>
            <p class="text-(--b-text)">{{ $item['text'] }}</p>
          </div>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
