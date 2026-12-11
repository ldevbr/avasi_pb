<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-16 pb-20 border-b border-(--b-text)/20">
      <h2 class="text-6xl md:text-8xl xl:text-9xl font-bold font-heading tracking-px-n leading-none md:max-w-3xl text-(--b-heading)">{{ $data['title'] }}</h2>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="flex flex-wrap -m-8">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/3 p-8">
        <div class="md:max-w-xs">
          <div class="flex flex-col justify-between h-full">
            <div class="mb-7">
              <h3 class="mb-7 text-2xl font-semibold leading-snug text-(--b-heading)">{{ $item['title'] }}</h3>
              <p class="text-(--b-text) font-medium leading-relaxed">{{ $item['text'] }}</p>
            </div>
            <x-pb::button :pb="$pb" :button="$item['button']" class="inline-flex items-center max-w-max text-(--b-accent) hover:text-(--b-accent)"><x-slot:after><svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5 3.75L15.75 9M15.75 9L10.5 14.25M15.75 9L2.25 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
          </div>
        </div>
      </div>
      @endforeach
      </div>
    @endif
  </div>
</div>
