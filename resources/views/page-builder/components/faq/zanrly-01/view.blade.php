<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="relative px-8 overflow-hidden rounded-3xl">
      <div class="relative z-10">
        <div class="mb-10 md:max-w-xl mx-auto text-center">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="inline-block mb-5 text-sm text-(--b-accent) font-bold uppercase tracking-widest">{{ $data['badge'] }}</span>
          @endif
          <h2 class="font-heading mb-6 text-4xl md:text-5xl lg:text-6xl text-(--b-heading) font-black tracking-tight">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-(--b-text) font-bold">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        <div class="max-w-3xl mx-auto">
          <div class="flex flex-wrap -m-3 mb-10">
            @foreach ($data['questions'] as $item)
            <div class="w-full p-3">
              <div class="block p-10 bg-(--b-surface) rounded-3xl cursor-pointer">
                <div class="flex flex-wrap -m-2">
                  <div class="flex-1 p-2">
                    <h3 class="font-heading text-xl text-(--b-heading) font-black">{{ $item['question'] }}</h3>
                    <div class="overflow-hidden h-0 duration-500">
                        <p class="text-(--b-text) mt-4 font-bold">{{ $item['answer'] }}</p>
                    </div>
                  </div>
                  <div class="w-auto p-2">
                    <span class="inline-block transform">
                        <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.9207 8.17999H11.6907H6.08072C5.12072 8.17999 4.64073 9.33999 5.32073 10.02L10.5007 15.2C11.3307 16.03 12.6807 16.03 13.5107 15.2L15.4807 13.23L18.6907 10.02C19.3607 9.33999 18.8807 8.17999 17.9207 8.17999Z" fill="currentColor"></path>
                        </svg>
                    </span>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
            </div>
          <p class="text-(--b-text) font-bold text-center">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <span>{{ $data['extra_text'] }}</span>
            @endif
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'text-(--b-accent) hover:text-(--b-accent)'])
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
