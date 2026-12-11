<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="relative p-12 overflow-hidden rounded-2xl">
      <div class="relative">
        <h2 class="font-heading mb-2 text-6xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h2>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <h2 class="font-heading mb-8 text-6xl text-(--b-text) tracking-tighter">{{ $data['subtitle'] }}</h2>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block mb-32 lg:mb-48 px-5 py-4 font-semibold tracking-tight'])
        <ul class="flex flex-wrap -m-4">
          @if ($elements['secondary_button'])
          <li class="p-4">
            <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="flex flex-wrap"><x-slot:before><svg class="mr-3" width="26" height="26" viewbox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.25 13L11.75 15.5L16.75 10.5M24.25 13C24.25 19.2132 19.2132 24.25 13 24.25C6.7868 24.25 1.75 19.2132 1.75 13C1.75 6.7868 6.7868 1.75 13 1.75C19.2132 1.75 24.25 6.7868 24.25 13Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:before></x-pb::button>
          </li>
          @endif
          @if ($elements['link'])
          <li class="p-4">
            <x-pb::button :pb="$pb" :button="$data['link']" class="flex flex-wrap"><x-slot:before><svg class="mr-3" width="26" height="26" viewbox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.25 13L11.75 15.5L16.75 10.5M24.25 13C24.25 19.2132 19.2132 24.25 13 24.25C6.7868 24.25 1.75 19.2132 1.75 13C1.75 6.7868 6.7868 1.75 13 1.75C19.2132 1.75 24.25 6.7868 24.25 13Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:before></x-pb::button>
          </li>
          @endif
          @if ($elements['link_2'])
          <li class="p-4">
            <x-pb::button :pb="$pb" :button="$data['link_2']" class="flex flex-wrap"><x-slot:before><svg class="mr-3" width="26" height="26" viewbox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.25 13L11.75 15.5L16.75 10.5M24.25 13C24.25 19.2132 19.2132 24.25 13 24.25C6.7868 24.25 1.75 19.2132 1.75 13C1.75 6.7868 6.7868 1.75 13 1.75C19.2132 1.75 24.25 6.7868 24.25 13Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:before></x-pb::button>
          </li>
          @endif
          @if ($elements['link_3'])
          <li class="p-4">
            <x-pb::button :pb="$pb" :button="$data['link_3']" class="flex flex-wrap"><x-slot:before><svg class="mr-3" width="26" height="26" viewbox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.25 13L11.75 15.5L16.75 10.5M24.25 13C24.25 19.2132 19.2132 24.25 13 24.25C6.7868 24.25 1.75 19.2132 1.75 13C1.75 6.7868 6.7868 1.75 13 1.75C19.2132 1.75 24.25 6.7868 24.25 13Z" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:before></x-pb::button>
          </li>
          @endif
        </ul>
      </div>
    </div>
  </div>
</div>
