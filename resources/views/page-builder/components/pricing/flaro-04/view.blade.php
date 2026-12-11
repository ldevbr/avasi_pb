<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 container px-4 mx-auto">
    <h2 class="mb-6 text-6xl md:text-8xl xl:text-9xl font-bold font-heading tracking-px-n leading-none md:max-w-xl mx-auto text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="mb-20 text-lg text-(--b-heading) text-center font-medium leading-normal md:max-w-lg mx-auto">{{ $data['subtitle'] }}</p>
    @endif
    <div class="md:max-w-4xl mx-auto">
      <div class="flex flex-wrap -m-5">
        @foreach ($data['plans'] as $item)
        <div class="w-full md:w-1/2 p-5">
          <div class="bg-(--b-background)/90 border border-(--b-text)/20 rounded-4xl shadow-2xl">
            <div class="border-b border-(--b-text)/20">
              <div class="py-7 px-9">
                <h3 class="mb-3 text-xl text-(--b-heading) font-bold leading-snug">{{ $item['name'] }}</h3>
                <p class="text-(--b-text) font-medium leading-relaxed">{{ $item['text'] }}</p>
              </div>
            </div>
            <div class="pt-8 pb-9 px-9">
              <p class="mb-6 text-(--b-text) font-medium leading-relaxed">{{ $item['extra_text'] }}</p>
              <ul class="mb-11">
                @foreach ($pb->lines($item['features']) as $line)
                <li class="mb-4 flex items-center">
                  <svg class="mr-2" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7.5 10L9.16667 11.6667L12.5 8.33333M17.5 10C17.5 14.1421 14.1421 17.5 10 17.5C5.85786 17.5 2.5 14.1421 2.5 10C2.5 5.85786 5.85786 2.5 10 2.5C14.1421 2.5 17.5 5.85786 17.5 10Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                  <p class="font-semibold leading-normal">{{ $line }}</p>
                </li>
                @endforeach
                </ul>
              <p class="mb-6 text-xl text-(--b-text) font-semibold leading-normal">{{ $item['price'] }}</p>
              <div class="md:inline-block">
                @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn py-4 px-10 w-full font-semibold ease-in-out'])
              </div>
            </div>
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
</div>
