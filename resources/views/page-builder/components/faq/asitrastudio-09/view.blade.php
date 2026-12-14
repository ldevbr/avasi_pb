<div class="overflow-x-clip">
  <div class="pb-container">
    <h1 class="pb-title mb-20 text-(--b-heading)">{{ $data['title'] }}</h1>
    <div class="flex flex-wrap -mx-4 -mb-20">
      @foreach ($data['questions'] as $item)
      <div class="w-full sm:w-1/2 lg:w-1/3 px-4 mb-20">
        <div class="max-w-sm pr-10">
          <h4 class="pb-heading mb-6 text-(--b-heading)">{{ $item['question'] }}</h4>
          <p class="text-(--b-text)">{{ $item['answer'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
    <div class="mt-20 text-center">
      <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn-secondary group"><x-slot:after><span class="group-hover:rotate-45 transform transition duration-100"><svg width="11" height="11" viewbox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9.5 1.5L1.5 9.5" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path><path d="M9.5 8.83571V1.5H2.16429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path></svg></span></x-slot:after></x-pb::button>
    </div>
  </div>
</div>
