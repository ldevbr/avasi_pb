<div class="overflow-x-clip">
  <div class="pb-container">
    <h1 class="pb-title mb-20 text-(--b-heading)">{{ $data['title'] }}</h1>
    <div class="flex flex-wrap -mx-4 mb-20">
      @foreach ($data['questions'] as $item)
      <div class="w-full lg:w-1/2 px-4 mb-8">
        <div class="pb-card py-12 px-6 sm:px-12 border">
            <div class="flex">
                <div class="max-w-md pr-10">
                <span class="block mb-3 text-(--b-text)">{{ $item['extra_text'] }}</span>
                <h4 class="pb-heading text-(--b-heading)">{{ $item['question'] }}</h4>
                </div>
                <div class="ml-auto self-center">
                <span class="shrink-0 inline-flex ml-4 items-center justify-center w-12 h-12 text-(--b-heading) hover:text-(--b-background) border border-(--b-text)/20 hover:bg-(--b-heading) rounded-full transition duration-150">
                    <span class="inline-block transform">
                        <svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.459 10.4893L9.21179 14.7365L4.9646 10.4893" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M9.21094 2.84155L9.21094 14.6175" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                </span>
                </div>
            </div>
            <div class="duration-500">
                <p class="text-(--b-text) mt-6">{{ $item['answer'] }}</p>
            </div>
        </div>
      </div>
      @endforeach
      </div>
    <div class="text-center">
      <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-100"><svg width="11" height="11" viewbox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.5 1.5L1.5 9.5" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9.5 8.83571V1.5H2.16429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
    </div>
  </div>
</div>
