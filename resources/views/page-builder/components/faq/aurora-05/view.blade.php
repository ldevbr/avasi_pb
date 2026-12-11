<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="text-center mb-20">
      <h1 class="font-heading tracking-tight text-4xl sm:text-5xl font-semibold text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
    </div>
    <div class="flex flex-wrap -mx-4 lg:-mx-12 -mb-16">
      @foreach ($data['questions'] as $item)
      <div class="w-full sm:w-1/2 md:w-1/3 px-4 lg:px-12 mb-16">
        <div class="max-w-sm">
          <h6 class="text-xl font-semibold text-(--b-heading) mb-1">{{ $item['question'] }}</h6>
          <p class="text-(--b-heading)">{{ $item['answer'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
    <div class="mt-16 py-4 px-6 bg-(--b-heading)/10 rounded-xl">
      <div class="sm:flex items-center">
        <div class="sm:flex mb-6 md:mb-0 items-center">
          <div class="shrink-0 flex items-center">
            <div class="inline-flex items-center justify-center p-1 bg-(--b-accent) rounded-full">
              <div class="inline-flex items-center justify-center w-14 h-14 bg-(--b-accent) rounded-full">
                <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8 10L12 10L16 10" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M8 14L10 14L12 14" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 13.8214 2.48697 15.5291 3.33782 17L2.5 21.5L7 20.6622C8.47087 21.513 10.1786 22 12 22Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </div>
            </div>
            @if ($elements['image'])
            <div class="-ml-4 inline-flex items-center justify-center p-1 bg-(--b-accent) rounded-full">
              @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'block w-14 h-14', 'placeholderClass' => 'block w-14 h-14'])
            </div>
            @endif
          </div>
          <div class="mt-6 md:mt-0 sm:ml-6">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h6 class="font-semibold text-(--b-background)/50 mb-1">{{ $data['extra_text'] }}</h6>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <p class="text-sm text-(--b-background)/70">{{ $data['extra_text_2'] }}</p>
            @endif
          </div>
        </div>
        <div class="shrink-0 ml-auto sm:pl-4 text-right">
          <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary sm:shrink-0 group relative h-12 inline-flex w-full sm:w-auto items-center justify-center px-4 text-center text-base font-bold"><x-slot:after><span class="transform group-hover:translate-x-1 transition duration-200"><svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M5.00033 10H15.417M15.417 10L10.417 5M15.417 10L10.417 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
        </div>
      </div>
    </div>
  </div>
</div>
