<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-6">
      <div class="w-full md:w-1/2 p-6 md:pb-0">
        <div class="h-full md:max-w-md">
          <div class="flex flex-wrap h-full -m-6">
            <div class="w-full p-6">
              <h2 class="pb-title mb-5 text-(--b-heading)">{{ $data['title'] }}</h2>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="pb-lead text-(--b-text)">{{ $data['subtitle'] }}</p>
              @endif
            </div>
            <div class="w-full self-end p-6 md:pb-0"><div class="group inline-block font-heading font-medium text-(--b-heading) hover:text-(--b-heading) text-base overflow-hidden">
                @if ($elements['extra_text'] && filled($data['extra_text']))
                <p class="mb-1">{{ $data['extra_text'] }}</p>
                @endif
                <div class="w-full transform -translate-x-0 group-hover:translate-x-full h-px transition ease-in-out duration-500"></div></div></div>
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 p-6">
        <div class="flex flex-wrap justify-center md:max-w-lg md:mx-auto">
          @foreach ($data['questions'] as $item)
          <div class="w-full lg:w-auto">
            <div class="pb-7">
              <h3 class="pb-heading mb-4 text-(--b-heading)">{{ $item['question'] }}</h3>
              <p class="mb-7 text-(--b-heading)">{{ $item['answer'] }}</p>
              <div class="h-0.5"></div>
            </div>
          </div>
          @endforeach
          </div>
      </div>
    </div>
  </div>
</div>
