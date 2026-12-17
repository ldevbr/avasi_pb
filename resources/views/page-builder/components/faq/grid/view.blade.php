<div class="pb-container">
    @include('page-builder.partials.heading')
    <dl class="mt-14 grid gap-x-12 gap-y-10 md:grid-cols-2">
        @foreach ($data['questions'] as $question)
            <div>
                <dt class="pb-heading">{{ $question['question'] }}</dt>
                <dd class="mt-3 leading-relaxed whitespace-pre-line">{{ $question['answer'] }}</dd>
            </div>
        @endforeach
    </dl>
</div>
