<div class="p-4 border rounded">
    <h3>{{ $question->title }}</h3>
    <form id="answerForm">
        @csrf
        <input type="hidden" name="question_id" value="{{ $question->id }}">

        @foreach($answers as $answer)
            <label>
                <input type="radio" name="answer_id" value="{{ $answer['id'] }}">
                {{ $answer['answer'] }}
            </label><br>
        @endforeach

        <button type="submit">Submit</button>
        @if(empty($is_last) || !$is_last)
            <button type="button" onclick="skipQuestion({{ $question->id }})">Skip</button>
        @endif
    </form>
</div>

<script>
    $('#answerForm').submit(function(e){
        e.preventDefault();

        let $form = $(this);
        let $btn = $form.find('button[type=submit]');
        $btn.prop('disabled', true).text('Submitting...');

        $.post('/answer', $form.serialize(), function(){
            loadQuestion();
        }).always(function(){
            $btn.prop('disabled', false).text('Submit'); // re-enable for next question
        });
    });
</script>
