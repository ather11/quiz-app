<!DOCTYPE html>
<html>
<head>
    <title>Results</title>
</head>
<body class="p-6">
<h2>Results for {{ $user->name }}</h2>
<p>Correct: {{ $correct }}</p>
<p>Wrong: {{ $wrong }}</p>

<table border="1" cellpadding="6">
    <thead>
    <tr>
        <th>Question</th>
        <th>Your Answer</th>
        <th>Correct?</th>
    </tr>
    </thead>
    <tbody>
    @foreach($results as $res)
        <tr>
            <td>{{ $res->question->title }}</td>
            <td>{{ $res->answer ? $res->answer->answer : 'Skipped' }}</td>
            <td>{{ $res->is_correct ? '✅' : '❌' }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>

<button onclick="retakeQuiz()">Retake Quiz</button>

<script>
    function retakeQuiz() {
        $.post('/retake', {_token: '{{ csrf_token() }}'}, function(res){
            if(res.success){
                $('#results-box').hide();
                $('#quiz-box').show();
                loadQuestion();
            }
        });
    }
</script>
