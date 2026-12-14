<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="mb-20 md:mb-28 text-center">
      <div class="inline-flex px-5 py-2 items-center mb-10 bg-(--b-accent)/10 rounded-full">
        <span class="block w-2 h-2 mr-2 rounded-full bg-(--b-accent)"></span>
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow">{{ $data['badge'] }}</span>
        @endif
      </div>
      <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
    </div>
    <div class="flex flex-wrap -mx-4 mb-20 md:mb-28">
      @foreach ($data['questions'] as $item)
      <div class="w-full lg:w-1/2 px-4 mb-14">
        <div class="flex mb-14 flex-wrap items-start">
          <div class="w-full md:w-11 pt-12 mb-6 md:mb-0">
            <div class="flex w-11 h-11 mx-auto mb-5 items-center justify-center rounded-full bg-(--b-accent) text-sm font-medium">{{ $loop->iteration }}</div>
            <svg class="mx-auto" width="3" height="19" viewbox="0 0 3 19" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="1.25" cy="1.25" r="1.25" fill="currentColor"></circle><circle cx="1.25" cy="9.25" r="1.25" fill="currentColor"></circle><circle cx="1.25" cy="17.25" r="1.25" fill="currentColor"></circle></svg>
          </div>
          <div class="w-full md:w-5/6 md:pl-6">
            <div class="pb-card py-12 px-8 md:px-12 bg-(--b-background)">
              <div class="max-w-lg">
                <h4 class="pb-heading mb-5 text-(--b-heading)">{{ $item['question'] }}</h4>
                <p>{{ $item['answer'] }}</p>
              </div>
            </div>
          </div>
        </div>
        <div class="flex flex-wrap items-start">
          <div class="w-full md:w-11 pt-12 mb-6 md:mb-0">
            <div class="flex w-11 h-11 mx-auto mb-5 items-center justify-center rounded-full bg-(--b-accent) text-sm font-medium">{{ $loop->iteration }}</div>
            <svg class="mx-auto" width="3" height="19" viewbox="0 0 3 19" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="1.25" cy="1.25" r="1.25" fill="currentColor"></circle><circle cx="1.25" cy="9.25" r="1.25" fill="currentColor"></circle><circle cx="1.25" cy="17.25" r="1.25" fill="currentColor"></circle></svg>
          </div>
          <div class="w-full md:w-5/6 md:pl-6">
            <div class="pb-card py-12 px-8 md:px-12 bg-(--b-background)">
              <div class="max-w-lg">
                <h4 class="mb-5 text-(--b-heading)">{{ $item['extra_text'] }}</h4>
                <p>{{ $item['extra_text_2'] }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      @if ($elements['items'] && filled($data['items']))
      @foreach ($data['items'] as $item)
      <div class="w-full lg:w-1/2 px-4">
        <div class="flex mb-14 flex-wrap items-start">
          <div class="w-full md:w-11 pt-12 mb-6 md:mb-0">
            <div class="flex w-11 h-11 mx-auto mb-5 items-center justify-center rounded-full bg-(--b-accent) text-sm font-medium">{{ $loop->iteration }}</div>
            <svg class="mx-auto" width="3" height="19" viewbox="0 0 3 19" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="1.25" cy="1.25" r="1.25" fill="currentColor"></circle><circle cx="1.25" cy="9.25" r="1.25" fill="currentColor"></circle><circle cx="1.25" cy="17.25" r="1.25" fill="currentColor"></circle></svg>
          </div>
          <div class="w-full md:w-5/6 md:pl-6">
            <div class="pb-card py-12 px-8 md:px-12 bg-(--b-background)">
              <div class="max-w-lg">
                <h4 class="pb-heading mb-5 text-(--b-heading)">{{ $item['title'] }}</h4>
                <p>{{ $item['text'] }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endforeach
      @endif
      </div>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <div class="text-center">
      <div class="pb-card group relative inline-block h-16 w-full sm:w-40 bg-(--b-heading) text-(--b-background)">
        <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
          <div class="pb-card flex h-full w-full items-center justify-center bg-(--b-accent) border-2 border-(--b-button-text)/20">
            <span class="pb-lead uppercase">{{ $data['subtitle'] }}</span>
          </div>
        </div>
      </div>
    </div>
    @endif
  </div>
</div>
