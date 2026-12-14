<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="pb-container">
      <div class="max-w-xl mb-24 mx-auto text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="pb-eyebrow inline-block py-1 px-3 mb-4 text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
        @endif
        <h1 class="pb-title text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
      </div>
    </div>
  </div>
  <div class="relative">
    <div class="overflow-hidden h-full">
        <div class="absolute left-1/2 transform -translate-x-1/2">
            <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['testimonials'] as $item)
                <div class="shrink-0 h-full w-full p-5 snap-start">
                    <div class="flex mb-8 overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
                      <div class="w-full max-w-sm shrink-0 mr-8 snap-start">
                        <div class="pb-card p-6 bg-(--b-background) shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar'], 'role' => 'avatar', 'frame' => 'block w-15 h-15 rounded-full'])
                            <div class="ml-5">
                              <span class="pb-heading block">{{ $item['name'] }}</span>
                              <span class="text-sm block text-(--b-text)">{{ $item['role'] }}</span>
                            </div>
                          </div>
                          <p class="pb-quote text-(--b-heading) mb-6">{{ $item['quote'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_3'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_4'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_5'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_6'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm shrink-0 mr-8 snap-start">
                        <div class="pb-card p-6 bg-(--b-background) shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_7'], 'role' => 'avatar', 'frame' => 'block w-15 h-15 rounded-full'])
                            <div class="ml-5">
                              <span class="block">{{ $item['text'] }}</span>
                              <span class="text-sm block text-(--b-text)">{{ $item['text_2'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_3'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_8'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_9'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_10'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_11'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_12'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm shrink-0 mr-8 snap-start">
                        <div class="pb-card p-6 bg-(--b-background) shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_13'], 'role' => 'avatar', 'frame' => 'block w-15 h-15 rounded-full'])
                            <div class="ml-5">
                              <span class="block">{{ $item['text_4'] }}</span>
                              <span class="text-sm block text-(--b-text)">{{ $item['text_5'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_6'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_14'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_15'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_16'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_17'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_18'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm shrink-0 mr-8 snap-start">
                        <div class="pb-card p-6 bg-(--b-background) shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_19'], 'role' => 'avatar', 'frame' => 'block w-15 h-15 rounded-full'])
                            <div class="ml-5">
                              <span class="block">{{ $item['text_7'] }}</span>
                              <span class="text-sm block text-(--b-text)">{{ $item['text_8'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_9'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_20'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_21'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_22'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_23'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_24'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm shrink-0 mr-8 snap-start">
                        <div class="pb-card p-6 bg-(--b-background) shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_25'], 'role' => 'avatar', 'frame' => 'block w-15 h-15 rounded-full'])
                            <div class="ml-5">
                              <span class="block">{{ $item['text_10'] }}</span>
                              <span class="text-sm block text-(--b-text)">{{ $item['text_11'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_12'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_26'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_27'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_28'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_29'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_30'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm shrink-0 mr-8 snap-start">
                        <div class="pb-card p-6 bg-(--b-background) shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_31'], 'role' => 'avatar', 'frame' => 'block w-15 h-15 rounded-full'])
                            <div class="ml-5">
                              <span class="block">{{ $item['text_13'] }}</span>
                              <span class="text-sm block text-(--b-text)">{{ $item['text_14'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_15'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_32'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_33'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_34'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_35'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_36'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="flex mb-15 overflow-x-auto snap-x snap-mandatory [scrollbar-width:thin]">
                      <div class="w-full max-w-sm shrink-0 mr-8 snap-start">
                        <div class="pb-card p-6 bg-(--b-background) shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_37'], 'role' => 'avatar', 'frame' => 'block w-15 h-15 rounded-full'])
                            <div class="ml-5">
                              <span class="block">{{ $item['text_16'] }}</span>
                              <span class="text-sm block text-(--b-text)">{{ $item['text_17'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_18'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_38'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_39'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_40'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_41'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_42'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm shrink-0 mr-8 snap-start">
                        <div class="pb-card p-6 bg-(--b-background) shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_43'], 'role' => 'avatar', 'frame' => 'block w-15 h-15 rounded-full'])
                            <div class="ml-5">
                              <span class="block">{{ $item['text_19'] }}</span>
                              <span class="text-sm block text-(--b-text)">{{ $item['text_20'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_21'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_44'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_45'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_46'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_47'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_48'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm shrink-0 mr-8 snap-start">
                        <div class="pb-card p-6 bg-(--b-background) shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_49'], 'role' => 'avatar', 'frame' => 'block w-15 h-15 rounded-full'])
                            <div class="ml-5">
                              <span class="block">{{ $item['text_22'] }}</span>
                              <span class="text-sm block text-(--b-text)">{{ $item['text_23'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_24'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_50'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_51'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_52'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_53'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_54'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm shrink-0 mr-8 snap-start">
                        <div class="pb-card p-6 bg-(--b-background) shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_55'], 'role' => 'avatar', 'frame' => 'block w-15 h-15 rounded-full'])
                            <div class="ml-5">
                              <span class="block">{{ $item['text_25'] }}</span>
                              <span class="text-sm block text-(--b-text)">{{ $item['text_26'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_27'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_56'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_57'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_58'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_59'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_60'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm shrink-0 mr-8 snap-start">
                        <div class="pb-card p-6 bg-(--b-background) shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_61'], 'role' => 'avatar', 'frame' => 'block w-15 h-15 rounded-full'])
                            <div class="ml-5">
                              <span class="block">{{ $item['text_28'] }}</span>
                              <span class="text-sm block text-(--b-text)">{{ $item['text_29'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_30'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_62'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_63'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_64'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_65'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_66'], 'role' => 'avatar', 'frame' => 'block mr-1.5 size-12'])
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                @endforeach
                </div>
        </div>
    </div>
    <div class="px-5">
      <div class="relative flex items-center justify-center">
      </div>
    </div>
  </div>
</div>
