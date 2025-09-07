<div class="p-4 border rounded shadow-md">
    <h3 class="text-lg font-bold mb-3">{{ $question['text'] }}</h3>

    <form id="answerForm">
        @csrf
        <input type="hidden" name="question_id" value="{{ $question['id'] }}">

        <div class="space-y-2">
            @foreach($question['answers'] as $answer)
                <label class="block">
                    <input type="radio" name="answer_id" value="{{ $answer['id'] }}">
                    {{ $answer['answer_text'] }}
                </label>
            @endforeach
        </div>

        <div class="mt-4 flex space-x-2">
            <button type="submit" class="bg-blue-500 px-4 py-2 text-white rounded">
                Submit
            </button>
            <button type="button" class="bg-gray-500 px-4 py-2 text-white rounded"
                    onclick="skipQuestion({{ $question['id'] }})">
                Skip
            </button>
        </div>
    </form>
</div>

<script>
    $('#answerForm').submit(function(e){
        e.preventDefault();
        $.post('/answer', $(this).serialize(), function(){
            loadQuestion();
        });
    });
</script>
