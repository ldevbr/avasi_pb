<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -m-4">
      <div class="w-full md:w-1/2 p-4">
        <div class="flex flex-col justify-between h-full">
          <div class="flex-initial mb-10">
            <div class="md:max-w-lg">
              <h2 class="font-heading mb-6 text-4xl md:text-5xl lg:text-6xl text-(--b-heading) font-black tracking-tight">{{ $data['title'] }}</h2>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="text-(--b-text) font-bold">{{ $data['subtitle'] }}</p>
              @endif
            </div>
          </div>
          <div class="flex-initial">
            <div class="flex flex-wrap -m-4">
              @foreach ($data['questions'] as $item)
              <div class="w-full p-4">
                <div class="block p-10 bg-(--b-background) rounded-3xl cursor-pointer">
                  <div class="flex flex-wrap -m-2">
                    <div class="flex-1 p-2">
                      <h3 class="font-heading text-xl text-(--b-heading) font-black">{{ $item['question'] }}</h3>
                      <div class="overflow-hidden h-0 duration-500">
                          <p class="text-(--b-text) mt-3 font-bold">{{ $item['answer'] }}</p>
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
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto md:mr-0 w-full', 'placeholderClass' => 'mx-auto md:mr-0 w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
