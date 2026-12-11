<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative z-10 container px-4 mx-auto">
    <div class="flex flex-wrap items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-lg">
          <h2 class="mb-6 text-6xl md:text-7xl text-(--b-heading) font-bold tracking-px-n leading-tight">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="mb-8 text-(--b-heading)/70 font-medium md:max-w-md">{{ $data['subtitle'] }}</p>
          @endif
          <div class="flex flex-wrap -m-2">
            <div class="w-full md:w-auto p-2">
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary py-4 px-6 w-full font-medium shadow-2xl ease-in-out'])
            </div>
            @if ($elements['secondary_button'])
            <div class="w-full md:w-auto p-2">
              <x-pb::button :pb="$pb" :button="$data['secondary_button']" class="pb-btn-secondary inline-flex items-center justify-center py-4 px-6 w-full font-medium border bg-transparent ease-in-out"><x-slot:before><svg class="mr-2.5" width="19" height="18" viewbox="0 0 19 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.75 3.75C2.75 2.92157 3.42157 2.25 4.25 2.25H6.70943C7.03225 2.25 7.31886 2.45657 7.42094 2.76283L8.5443 6.13291C8.66233 6.48699 8.50203 6.87398 8.1682 7.0409L6.47525 7.88737C7.30194 9.72091 8.77909 11.1981 10.6126 12.0247L11.4591 10.3318C11.626 9.99796 12.013 9.83767 12.3671 9.9557L15.7372 11.0791C16.0434 11.1811 16.25 11.4677 16.25 11.7906V14.25C16.25 15.0784 15.5784 15.75 14.75 15.75H14C7.7868 15.75 2.75 10.7132 2.75 4.5V3.75Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:before></x-pb::button>
            </div>
            @endif
          </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-1/2 p-8">
        @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'mx-auto w-full', 'placeholderClass' => 'mx-auto w-full aspect-[4/3]'])
      </div>
      @endif
    </div>
  </div>
</div>
