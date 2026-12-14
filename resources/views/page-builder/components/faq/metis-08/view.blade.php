<div class="bg-no-repeat overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-sm mx-auto mb-12 text-center">
      <h2 class="pb-title mb-4 text-(--b-heading)">{{ $data['title'] }}</h2>
      <p class="text-sm md:text-base leading-loose text-(--b-text)">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span class="pb-lead">{{ $data['subtitle'] }}</span>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link'])
      </p>
    </div>
    @if ($elements['items'] && filled($data['items']))
    <div class="max-w-3xl mx-auto">
      <ul class="space-y-4">
        @foreach ($data['items'] as $item)
        <li class="pb-card px-6 py-4 bg-(--b-background) shadow-sm">
          <x-pb::button :pb="$pb" :button="$item['button']" class="pb-link w-full flex justify-between items-center text-left"><x-slot:after><span class="inline-block transform text-(--b-text)"><svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></span></x-slot:after></x-pb::button>
          <div class="duration-500">
              <p class="mt-2 text-(--b-text)">{{ $item['text'] }}</p>
          </div>
        </li>
        @endforeach
        </ul>
    </div>
    @endif
  </div>
</div>
