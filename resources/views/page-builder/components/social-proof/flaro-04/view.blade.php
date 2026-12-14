<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title mb-5 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="pb-lead mb-20 text-(--b-text) text-center md:max-w-xl mx-auto">{{ $data['subtitle'] }}</p>
    @endif
    @foreach ($data['logos'] as $item)
    <div class="pb-container">
      <div class="flex flex-wrap items-center -m-6 lg:-m-14">
        <div class="w-full sm:w-1/2 lg:w-1/4 p-6 lg:p-14">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
        </div>
        <div class="w-full sm:w-1/2 lg:w-1/4 p-6 lg:p-14">
          @include('page-builder.partials.image', ['image' => $item['logo_2'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
        </div>
        <div class="w-full sm:w-1/2 lg:w-1/4 p-6 lg:p-14">
          @include('page-builder.partials.image', ['image' => $item['logo_3'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
        </div>
        <div class="w-full sm:w-1/2 lg:w-1/4 p-6 lg:p-14">
          @include('page-builder.partials.image', ['image' => $item['logo_4'], 'role' => 'logo', 'frame' => 'mx-auto h-10 w-32'])
        </div>
      </div>
    </div>
    @endforeach
    <div class="max-w-max mx-auto">
      <x-pb::button :pb="$pb" :button="$data['button']" class="pb-link inline-flex items-center"><x-slot:after><svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5 3.75L15.75 9M15.75 9L10.5 14.25M15.75 9L2.25 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
    </div>
  </div>
</div>
