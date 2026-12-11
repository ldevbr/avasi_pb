<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-7xl mx-auto">
      <div class="max-w-xl mb-24 mx-auto text-center">
        @if ($elements['badge'] && filled($data['badge']))
        <span class="inline-block py-1 px-3 mb-4 text-xs font-semibold text-(--b-accent) bg-(--b-accent)/10 rounded-full">{{ $data['badge'] }}</span>
        @endif
        <h1 class="font-heading text-4xl sm:text-6xl font-bold text-(--b-heading) mb-6">{{ $data['title'] }}</h1>
      </div>
    </div>
  </div>
  <div class="relative">
    <div class="overflow-hidden h-full">
        <div class="absolute left-1/2 transform -translate-x-1/2">
            <div class="flex -m-5 overflow-x-auto snap-x snap-mandatory [scrollbar-width:none]">
                @foreach ($data['testimonials'] as $item)
                <div class="shrink-0 h-full w-full p-5 snap-start">
                    <div class="flex mb-8 justify-center">
                      <div class="w-full max-w-sm shrink-0 mr-8">
                        <div class="p-6 bg-(--b-background) rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar'], 'class' => 'block w-15 h-15 rounded-full', 'placeholderClass' => 'block w-15 h-15 rounded-full size-10'])
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">{{ $item['name'] }}</span>
                              <span class="block text-sm text-(--b-text)">{{ $item['role'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['quote'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_2'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_3'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_4'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_5'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_6'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm shrink-0 mr-8">
                        <div class="p-6 bg-(--b-background) rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_7'], 'class' => 'block w-15 h-15 rounded-full', 'placeholderClass' => 'block w-15 h-15 rounded-full size-10'])
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">{{ $item['text'] }}</span>
                              <span class="block text-sm text-(--b-text)">{{ $item['text_2'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_3'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_8'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_9'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_10'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_11'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_12'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm shrink-0 mr-8">
                        <div class="p-6 bg-(--b-background) rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_13'], 'class' => 'block w-15 h-15 rounded-full', 'placeholderClass' => 'block w-15 h-15 rounded-full size-10'])
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">{{ $item['text_4'] }}</span>
                              <span class="block text-sm text-(--b-text)">{{ $item['text_5'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_6'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_14'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_15'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_16'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_17'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_18'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm shrink-0 mr-8">
                        <div class="p-6 bg-(--b-background) rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_19'], 'class' => 'block w-15 h-15 rounded-full', 'placeholderClass' => 'block w-15 h-15 rounded-full size-10'])
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">{{ $item['text_7'] }}</span>
                              <span class="block text-sm text-(--b-text)">{{ $item['text_8'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_9'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_20'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_21'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_22'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_23'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_24'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm shrink-0 mr-8">
                        <div class="p-6 bg-(--b-background) rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_25'], 'class' => 'block w-15 h-15 rounded-full', 'placeholderClass' => 'block w-15 h-15 rounded-full size-10'])
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">{{ $item['text_10'] }}</span>
                              <span class="block text-sm text-(--b-text)">{{ $item['text_11'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_12'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_26'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_27'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_28'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_29'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_30'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm shrink-0 mr-8">
                        <div class="p-6 bg-(--b-background) rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_31'], 'class' => 'block w-15 h-15 rounded-full', 'placeholderClass' => 'block w-15 h-15 rounded-full size-10'])
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">{{ $item['text_13'] }}</span>
                              <span class="block text-sm text-(--b-text)">{{ $item['text_14'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_15'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_32'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_33'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_34'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_35'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_36'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="flex mb-15 justify-center">
                      <div class="w-full max-w-sm shrink-0 mr-8">
                        <div class="p-6 bg-(--b-background) rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_37'], 'class' => 'block w-15 h-15 rounded-full', 'placeholderClass' => 'block w-15 h-15 rounded-full size-10'])
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">{{ $item['text_16'] }}</span>
                              <span class="block text-sm text-(--b-text)">{{ $item['text_17'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_18'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_38'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_39'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_40'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_41'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_42'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm shrink-0 mr-8">
                        <div class="p-6 bg-(--b-background) rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_43'], 'class' => 'block w-15 h-15 rounded-full', 'placeholderClass' => 'block w-15 h-15 rounded-full size-10'])
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">{{ $item['text_19'] }}</span>
                              <span class="block text-sm text-(--b-text)">{{ $item['text_20'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_21'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_44'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_45'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_46'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_47'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_48'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm shrink-0 mr-8">
                        <div class="p-6 bg-(--b-background) rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_49'], 'class' => 'block w-15 h-15 rounded-full', 'placeholderClass' => 'block w-15 h-15 rounded-full size-10'])
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">{{ $item['text_22'] }}</span>
                              <span class="block text-sm text-(--b-text)">{{ $item['text_23'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_24'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_50'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_51'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_52'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_53'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_54'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm shrink-0 mr-8">
                        <div class="p-6 bg-(--b-background) rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_55'], 'class' => 'block w-15 h-15 rounded-full', 'placeholderClass' => 'block w-15 h-15 rounded-full size-10'])
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">{{ $item['text_25'] }}</span>
                              <span class="block text-sm text-(--b-text)">{{ $item['text_26'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_27'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_56'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_57'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_58'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_59'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_60'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                          </div>
                        </div>
                      </div>
                      <div class="w-full max-w-sm shrink-0 mr-8">
                        <div class="p-6 bg-(--b-background) rounded-4xl shadow-lg">
                          <div class="flex mb-6 items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_61'], 'class' => 'block w-15 h-15 rounded-full', 'placeholderClass' => 'block w-15 h-15 rounded-full size-10'])
                            <div class="ml-5">
                              <span class="block text-xl font-semibold leading-none">{{ $item['text_28'] }}</span>
                              <span class="block text-sm text-(--b-text)">{{ $item['text_29'] }}</span>
                            </div>
                          </div>
                          <p class="text-sm text-(--b-heading) mb-6">{{ $item['text_30'] }}</p>
                          <div class="flex items-center">
                            @include('page-builder.partials.image', ['image' => $item['avatar_62'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_63'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_64'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_65'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
                            @include('page-builder.partials.image', ['image' => $item['avatar_66'], 'class' => 'block mr-1.5', 'placeholderClass' => 'block mr-1.5 size-10 rounded-full'])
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
