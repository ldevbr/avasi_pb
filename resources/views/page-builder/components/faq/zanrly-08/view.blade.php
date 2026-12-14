<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-4">
      <div class="w-full md:w-1/2 p-4">
        <div class="flex flex-col justify-between h-full">
          <div class="flex-initial mb-10">
            <div class="md:max-w-lg">
              <h2 class="pb-title mb-6 text-(--b-heading)">{{ $data['title'] }}</h2>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
              @endif
            </div>
          </div>
          <div class="flex-initial">
            <div class="flex flex-wrap -m-4">
              @foreach ($data['questions'] as $item)
              <div class="w-full p-4">
                <div class="pb-card block p-10 bg-(--b-background) cursor-pointer">
                  <div class="flex flex-wrap -m-2">
                    <div class="flex-1 p-2">
                      <h3 class="pb-heading text-(--b-heading)">{{ $item['question'] }}</h3>
                      <div class="duration-500">
                          <p class="text-(--b-text) mt-3">{{ $item['answer'] }}</p>
                      </div>
                    </div>
                    <div class="w-auto p-2">
                        <span class="inline-block transform">
                            <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17.9207 8.17993L11.6907 8.17993H6.08072C5.12072 8.17993 4.64073 9.33993 5.32073 10.0199L10.5007 15.1999C11.3307 16.0299 12.6807 16.0299 13.5107 15.1999L15.4807 13.2299L18.6907 10.0199C19.3607 9.33993 18.8807 8.17993 17.9207 8.17993Z" fill="currentColor"></path>
                            </svg>
                        </span>
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
              </div>
          </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-4">
        @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'mx-auto md:mr-0 w-full aspect-[4/3] max-h-[40rem]'])
      </div>
      @endif
    </div>
  </div>
</div>
