@if ($elements['items'] && filled($data['items']))
<div class="overflow-x-clip">
      <div class="pb-container">
          <div class="flex flex-wrap -mx-4">
              @foreach ($data['items'] as $item)
              <div class="w-full sm:w-1/2 md:w-1/4 px-4 mb-10 md:mb-0">
                  <div class="text-center">
                      <h5 class="pb-heading text-(--b-heading) mb-4">{{ $item['title'] }}</h5>
                      <span class="text-(--b-heading) opacity-80">{{ $item['text'] }}</span>
                  </div>
              </div>
              @endforeach
              </div>
      </div>
  </div>
@endif
