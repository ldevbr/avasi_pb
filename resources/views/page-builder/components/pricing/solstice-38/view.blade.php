<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    @if ($elements['badge'] && filled($data['badge']))
    <div class="flex justify-center mb-4">
      <div class="inline-block px-3 py-1 rounded-lg border border-(--b-accent)/30 bg-(--b-accent)/10 text-(--b-accent) text-sm font-medium">{{ $data['badge'] }}</div>
    </div>
    @endif
    <h1 class="text-center text-(--b-heading) text-4xl lg:text-5xl font-bold font-heading mb-6 max-w-xl mx-auto">{{ $data['title'] }}</h1>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="text-(--b-heading) text-center text-lg mb-24 max-w-4xl mx-auto">{{ $data['subtitle'] }}</p>
    @endif
    <div class="bg-(--b-accent)/10 rounded-4xl px-5 lg:px-10 pt-6 lg:pt-12 max-w-4xl mx-auto mb-6">
      <div class="bg-(--b-accent) rounded-t-3xl pt-10">
        <div class="py-12 px-10 border-b border-(--b-button-text)/20">
          <div class="flex items-center justify-between flex-wrap gap-4 mb-6">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h2 class="text-(--b-button-text) text-4xl lg:text-6xl font-bold font-heading">{{ $data['extra_text'] }}</h2>
            @endif
            <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn w-full sm:w-auto text-center h-14 py-4 px-6 border shadow-sm flex items-center justify-center gap-2"><x-slot:after><svg xmlns="http://www.w3.org/2000/svg" width="21" height="20" viewbox="0 0 21 20" fill="none"><path d="M5.50002 10H15.9167M15.9167 10L10.9167 5M15.9167 10L10.9167 15" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
          </div>
          @if ($elements['note'] && filled($data['note']))
          <p class="text-(--b-button-text) text-lg">{{ $data['note'] }}</p>
          @endif
        </div>
        <div class="px-10 pt-12 pb-32">
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <h2 class="text-(--b-button-text) text-lg font-bold font-heading mb-4">{{ $data['extra_text_2'] }}</h2>
          @endif
          @if ($elements['items_2'] && filled($data['items_2']))
          <ul class="flex flex-col gap-4">
            @foreach ($data['items_2'] as $item)
            <li class="flex gap-4">
              <div class="w-6 h-6">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24" fill="none">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M2 12C2 6.47692 6.47692 2 12 2C17.5231 2 22 6.47692 22 12C22 17.5231 17.5231 22 12 22C6.47692 22 2 17.5231 2 12ZM15.7026 10.1395C15.7641 10.0575 15.8086 9.96402 15.8335 9.86456C15.8584 9.76511 15.8632 9.66168 15.8475 9.56036C15.8319 9.45904 15.7962 9.36187 15.7424 9.27456C15.6887 9.18725 15.618 9.11157 15.5346 9.05195C15.4512 8.99233 15.3567 8.94999 15.2567 8.92741C15.1567 8.90484 15.0532 8.90248 14.9523 8.92047C14.8514 8.93847 14.755 8.97646 14.669 9.03222C14.583 9.08797 14.5089 9.16036 14.4513 9.24513L11.1323 13.8913L9.46667 12.2256C9.32085 12.0898 9.12798 12.0158 8.9287 12.0193C8.72941 12.0228 8.53927 12.1036 8.39834 12.2445C8.2574 12.3854 8.17667 12.5756 8.17315 12.7748C8.16964 12.9741 8.24361 13.167 8.37949 13.3128L10.6872 15.6205C10.7661 15.6994 10.8613 15.7602 10.9661 15.7986C11.071 15.837 11.1829 15.8522 11.2941 15.843C11.4054 15.8338 11.5133 15.8006 11.6104 15.7455C11.7075 15.6904 11.7914 15.6149 11.8564 15.5241L15.7026 10.1395Z" fill="currentColor"></path>
                </svg>
              </div>
              <span class="text-(--b-button-text) text-lg">{{ $item['text'] }}</span>
            </li>
            @endforeach
            </ul>
          @endif
        </div>
      </div>
    </div>
    <div class="p-6 bg-(--b-accent) max-w-4xl mx-auto mb-20 rounded-3xl flex items-center justify-between flex-wrap gap-4">
      <div class="flex items-center flex-wrap gap-4">
        <div class="p-2 flex items-center justify-center border border-(--b-background)/20 bg-(--b-heading) shadow-xs rounded-xl text-(--b-background)">
          <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewbox="0 0 32 32" fill="none">
            <path d="M0 10.82H32C32 19.66 24.84 26.82 16 26.82C7.16 26.82 0 19.66 0 10.82Z" fill="url(#paint0_linear_199_2333)"></path>
            <path d="M32 10.82C32 13.03 30.51 15.47 26.59 15.47C23.17 15.47 19.32 13.1 16 10.82C19.52 8.39003 23.39 5.19003 26.59 5.19003C29.86 5.18003 32 8.17003 32 10.82Z" fill="url(#paint1_linear_199_2333)"></path>
            <path d="M0 10.82C0 13.03 1.49 15.47 5.41 15.47C8.83 15.47 12.68 13.1 16 10.82C12.48 8.38999 8.61 5.17999 5.41 5.17999C2.14 5.17999 0 8.16999 0 10.82Z" fill="url(#paint2_linear_199_2333)"></path>
            <defs><lineargradient x1="16" y1="13.371" x2="16" y2="26.161" gradientunits="userSpaceOnUse"><stop stop-color="#00D924"><stop offset="1" stop-color="#00CB1B"></stop></stop></lineargradient><lineargradient x1="24" y1="5.37103" x2="24" y2="16.756" gradientunits="userSpaceOnUse"><stop offset="0.156" stop-color="#009C00"><stop offset="1" stop-color="#00BE20"></stop></stop></lineargradient><lineargradient x1="8" y1="17.251" x2="8" y2="4.87599" gradientunits="userSpaceOnUse"><stop stop-color="#FFE37D"><stop offset="1" stop-color="#FFC900"></stop></stop></lineargradient></defs>
          </svg>
        </div>
        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
        <p class="text-(--b-button-text) text-sm max-w-sm">{{ $data['extra_text_3'] }}</p>
        @endif
      </div>
      @if ($elements['secondary_button'])
      @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary w-full sm:w-auto h-12 inline-flex items-center justify-center text-center whitespace-nowrap py-4 px-6 border shadow-sm text-sm font-semibold'])
      @endif
    </div>
    @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
    <h2 class="text-(--b-heading) text-4xl font-bold font-heading mb-14">{{ $data['extra_text_4'] }}</h2>
    @endif
    @if ($elements['items'] && filled($data['items']))
    @foreach ($data['items'] as $item)
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4">
        <div class="py-12 border-b border-(--b-accent) h-full">
          <h2 class="text-(--b-heading) text-xl font-bold font-heading mb-2">{{ $item['title'] }}</h2>
          <p class="text-(--b-heading)">{{ $item['text'] }}</p>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4">
        <div class="py-12 border-b border-(--b-accent) h-full">
          <h2 class="text-(--b-heading) text-xl font-bold font-heading mb-2">{{ $item['extra_text'] }}</h2>
          <p class="text-(--b-heading)">{{ $item['extra_text_2'] }}</p>
        </div>
      </div>
    </div>
    @endforeach
    @endif
    </div>
</div>
