<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4 relative">
    <div class="hidden md:block absolute top-0 left-0">
      <svg xmlns="http://www.w3.org/2000/svg" width="500" height="500" viewbox="0 0 500 500" fill="none">
        <path d="M0.5 498.311V304.054C0.5 136.406 136.406 0.5 304.054 0.5H498.311C498.967 0.5 499.5 1.03289 499.5 1.68919V136.561C499.5 137.217 498.967 137.75 498.311 137.75H342.061C290.59 137.75 239.516 163.123 201.319 201.319C163.123 239.516 137.75 290.59 137.75 342.061V498.311C137.75 498.967 137.217 499.5 136.561 499.5H1.68919C1.03249 499.5 0.5 498.967 0.5 498.311Z" fill="url(#paint0_linear_191_12192)" stroke="currentColor"></path>
        <defs><lineargradient x1="0" y1="500" x2="500" y2="0" gradientunits="userSpaceOnUse"><stop stop-color="#FF8A0A"><stop offset="1" stop-color="#FF8A0A" stop-opacity="0"></stop></stop></lineargradient></defs>
      </svg>
    </div>
    <div class="hidden md:block absolute top-0 right-0">
      <svg xmlns="http://www.w3.org/2000/svg" width="500" height="500" viewbox="0 0 500 500" fill="none">
        <path d="M499.5 1.68919V195.946C499.5 363.594 363.594 499.5 195.946 499.5H1.68919C1.03289 499.5 0.5 498.967 0.5 498.311V363.439C0.5 362.783 1.03289 362.25 1.68919 362.25H157.939C209.41 362.25 260.484 336.877 298.681 298.681C336.877 260.484 362.25 209.41 362.25 157.939V1.68919C362.25 1.03289 362.783 0.5 363.439 0.5H498.311C498.967 0.5 499.5 1.03289 499.5 1.68919Z" fill="url(#paint0_linear_191_12191)" stroke="currentColor"></path>
        <defs><lineargradient x1="499.998" y1="2.85805e-05" x2="8.49831" y2="500" gradientunits="userSpaceOnUse"><stop stop-color="#FF8A0A"><stop offset="1" stop-color="#FF8A0A" stop-opacity="0"></stop></stop></lineargradient></defs>
      </svg>
    </div>
    <div class="py-32 relative z-10">
      <h1 class="text-(--b-heading) text-center text-4xl lg:text-5xl font-bold font-heading mb-4 max-w-md lg:max-w-xl mx-auto">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-(--b-heading) text-center mb-10">{{ $data['subtitle'] }}</p>
      @endif
      <div class="flex justify-center flex-wrap gap-4">
        <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary w-full sm:w-auto py-3 px-5 h-14 border shadow-sm flex items-center justify-center gap-2"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="21" height="20" viewbox="0 0 21 20" fill="none"><path d="M5.49996 10H15.9166M15.9166 10L10.9166 5M15.9166 10L10.9166 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn w-full sm:w-auto text-center h-14 py-3 px-5 inline-flex items-center justify-center border shadow-sm font-bold font-heading'])
        @endif
      </div>
    </div>
  </div>
</div>
