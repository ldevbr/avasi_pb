<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="pb-container">
      <div class="text-center mb-20">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow inline-block py-1 px-3 mb-4 text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
        @endif
        <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
      </div>
      <div class="flex flex-wrap -mx-4 -mb-8">
        @if ($elements['items'] && filled($data['items']))
        <div class="w-full lg:w-1/3 px-4 mb-15 lg:mb-0">
          <div class="flex flex-wrap -mx-2 lg:flex-col lg:max-w-sm border-b lg:border-b-0 lg:border-r border-(--b-text)/20">
            @foreach ($data['items'] as $item)
            <div class="w-full md:w-1/2 lg:w-full px-2 mb-15">
              <h4 class="text-(--b-heading) mb-9">{{ $item['text'] }}</h4>
              <ul>
                <li class="mb-6">
                  <x-pb::button :pb="$pb" :button="$item['button']" class="pb-link flex items-center"><x-slot:before><svg width="12" height="12" viewbox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="6" cy="6" r="5" stroke="currentColor" stroke-width="2"></circle></svg></x-slot:before></x-pb::button>
                </li>
                <li class="mb-6">
                  <x-pb::button :pb="$pb" :button="$item['button_2']" class="pb-link flex items-center"><x-slot:before><svg width="12" height="12" viewbox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="6" cy="6" r="5" stroke="currentColor" stroke-width="2"></circle></svg></x-slot:before></x-pb::button>
                </li>
                <li class="mb-6">
                  <x-pb::button :pb="$pb" :button="$item['button_3']" class="pb-link flex items-center"><x-slot:before><svg width="12" height="12" viewbox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="6" cy="6" r="5" stroke="currentColor" stroke-width="2"></circle></svg></x-slot:before></x-pb::button>
                </li>
                <li>
                  <x-pb::button :pb="$pb" :button="$item['button_4']" class="pb-link flex items-center"><x-slot:before><svg width="12" height="12" viewbox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="6" cy="6" r="5" stroke="currentColor" stroke-width="2"></circle></svg></x-slot:before></x-pb::button>
                </li>
              </ul>
            </div>
            @endforeach
            </div>
        </div>
        @endif
        <div class="w-full lg:w-2/3 px-4">
          @foreach ($data['questions'] as $item)
          <div class="max-w-xl xl:max-w-3xl mx-auto lg:mr-0">
            <h2 class="pb-heading text-(--b-heading) mb-15">{{ $item['question'] }}</h2>
            <p class="text-xl text-(--b-heading) mb-12">
              <span>{{ $item['extra_text'] }}</span>
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-link inline-block'])
              <span>{{ $item['answer'] }}</span>
            </p>
            <h5 class="text-(--b-heading) mb-6">{{ $item['extra_text_2'] }}</h5>
            <ul class="text-xl text-(--b-heading) leading-relaxed mb-12">
              @foreach ($pb->lines($item['features']) as $line)
              <li>{{ $line }}</li>
              @endforeach
              </ul>
            <p class="text-xl text-(--b-heading)">
              <span>{{ $item['extra_text_3'] }}</span>
              @include('page-builder.partials.button', ['button' => $item['button_2'], 'class' => 'pb-link inline-block'])
              <span>{{ $item['extra_text_4'] }}</span>
            </p>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
