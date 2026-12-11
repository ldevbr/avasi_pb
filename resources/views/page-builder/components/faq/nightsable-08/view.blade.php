<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="mb-12 md:max-w-xl text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block mb-4 text-sm text-(--b-accent) font-medium tracking-tighter">{{ $data['badge'] }}</span>
      @endif
      <h2 class="font-heading text-7xl lg:text-8xl text-(--b-heading) tracking-7xl lg:tracking-8xl">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-4 mb-16">
      @foreach ($data['questions'] as $item)
      <div class="w-full md:w-1/2 lg:w-1/3 p-4">
        <div class="px-10 pt-14 pb-10 h-full bg-gradient-radial-dark border border-(--b-text)/30 rounded-3xl">
          <div class="flex flex-col justify-between h-full">
            <div class="w-auto">
              <h3 class="mb-6 text-2xl text-(--b-heading) tracking-2xl">{{ $item['question'] }}</h3>
              <p class="mb-16 text-(--b-heading)/60">{{ $item['answer'] }}</p>
            </div>
            <div class="w-auto">
              <x-pb::button :pb="$pb" :button="$item['button']" class="group inline-flex items-center"><x-slot:after><svg class="transform group-hover:rotate-90 transition duration-300" width="13" height="12" viewbox="0 0 13 12" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M11.5 0.75L1 11.25" stroke="white" stroke-width="1.43182" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M11.5 10.3781V0.75H1.87187" stroke="white" stroke-width="1.43182" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      </div>
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block px-8 py-4 max-w-max mx-auto font-medium tracking-tighter border-2'])
  </div>
</div>
