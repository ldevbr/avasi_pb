<div class="overflow-x-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-8">
      <div class="w-full lg:w-1/2 px-8 mb-12 lg:mb-0">
        <h2 class="pb-10 text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
        <div class="mb-20 py-px w-64 bg-(--b-accent)/30"></div>
        <ul>
          @foreach ($data['questions'] as $item)
          <li>
            <div class="py-8 border-b">
              <div class="flex justify-between items-center">
                <h3 class="mr-4 text-xl font-bold font-heading text-(--b-heading)">{{ $item['question'] }}</h3>
                <span class="p-4 inline-block border rounded-md hover:border-(--b-text)/20">
                    <div class="hidden">
                        <svg width="12" height="12" viewbox="0 0 12 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="12" width="2" height="12" transform="rotate(90 12 0)" fill="currentColor"></rect></svg>
                    </div>
                    <div>
                        <svg width="12" height="12" viewbox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="currentColor"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="currentColor"></rect></svg>
                    </div>
                </span>
              </div>
              <div class="overflow-hidden h-0 duration-500">
                  <p class="text-(--b-text) pt-10 pr-20">{{ $item['answer'] }}</p>
              </div>
            </div>
          </li>
          @endforeach
          </ul>
      </div>
      <div class="w-full lg:w-1/2 px-8">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <h2 class="pb-10 text-5xl font-bold font-heading text-(--b-heading)">{{ $data['subtitle'] }}</h2>
        @endif
        <div class="mb-20 py-px w-64 bg-(--b-accent)/30"></div>
        @if ($elements['items'] && filled($data['items']))
        <ul>
          @foreach ($data['items'] as $item)
          <li>
            <div class="py-8 border-b">
              <div class="flex justify-between items-center">
                <h3 class="mr-4 text-xl font-bold font-heading text-(--b-heading)">{{ $item['title'] }}</h3>
                <span class="p-4 inline-block border rounded-md hover:border-(--b-text)/20">
                    <div class="hidden">
                        <svg width="12" height="12" viewbox="0 0 12 2" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="12" width="2" height="12" transform="rotate(90 12 0)" fill="currentColor"></rect></svg>
                    </div>
                    <div>
                        <svg width="12" height="12" viewbox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="currentColor"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="currentColor"></rect></svg>
                    </div>
                </span>
              </div>
              <div class="overflow-hidden h-0 duration-500">
                  <p class="text-(--b-text) pt-10 pr-20">{{ $item['text'] }}</p>
              </div>
            </div>
          </li>
          @endforeach
          </ul>
        @endif
      </div>
    </div>
    <div class="mt-20 text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block font-bold font-heading py-5 px-8 uppercase'])</div>
  </div>
</div>
