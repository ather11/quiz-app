<!DOCTYPE html>
<html>
<head>
    <title>Laravel Quiz</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        .hidden { display: none; }
        .card { border: 1px solid #ccc; padding: 16px; margin: 10px 0; border-radius: 8px; }
        button { margin-top: 8px; padding: 6px 12px; }
    </style>
</head>
<body class="p-6">

<div id="welcome-box" class="card {{ $continue ? 'hidden' : '' }}">
    <h2>Welcome to Laravel Quiz</h2>
    <form id="startForm">
        @csrf
        <input type="text" name="name" placeholder="Enter your name" required>
        <button type="submit">Start Quiz</button>
    </form>
</div>

<div id="quiz-box" class="card {{ $continue ? '' : 'hidden' }}"></div>

<div id="results-box" class="card hidden"></div>

<script>
    @if($continue)
    loadQuestion();
    @endif
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    });
    $('#startForm').submit(function(e){
        e.preventDefault();
        $.ajax({
            url: '/start',
            type: 'POST',
            data: $(this).serialize(),
            success: function(res){
                if(res.success){
                    $('#welcome-box').hide();
                    $('#quiz-box').show();
                    loadQuestion();
                }
            },
            error: function(xhr){
                if(xhr.status === 422){
                    let errors = xhr.responseJSON.errors;
                    let msg = '';
                    $.each(errors, function(key, val){
                        msg += val[0] + '\n';
                    });
                    alert(msg);
                }
            }
        });
    });


    function loadQuestion() {
        $.ajax({
            url: '/question',
            type: 'GET',
            success: function(res){
                if(res.done){
                    loadResults(res.redirect);
                } else {
                    $('#quiz-box').html(res.html);
                }
            }
        });
    }

    function submitAnswer(form) {
        $.ajax({
            url: '/answer',
            type: 'POST',
            data: $(form).serialize(),
            success: function(res){
                loadQuestion();
            }
        });
        return false;
    }

    function skipQuestion(qid) {
        $.ajax({
            url: '/answer',
            type: 'POST',
            data: { question_id: qid, answer_id: null },
            success: function(res){
                loadQuestion();
            }
        });
    }

    function loadResults(url) {
        $.ajax({
            url: url,
            type: 'GET',
            success: function(res){
                $('#quiz-box').hide();
                $('#results-box').show();

                let html = `
                <h2>Results for ${res.user.name}</h2>
                <p>Correct: ${res.correct}</p>
                <p>Wrong: ${res.wrong}</p>
                <table border="1" cellpadding="6">
                    <thead>
                        <tr><th>Question</th><th>Your Answer</th><th>Correct?</th></tr>
                    </thead>
                    <tbody>
            `;

                res.results.forEach(r => {
                    html += `
                    <tr>
                        <td>${r.question}</td>
                        <td>${r.answer ?? 'Skipped'}</td>
                        <td>${r.is_correct ? '✅' : '❌'}</td>
                    </tr>
                `;
                });

                html += `</tbody></table>
                     <button onclick="retakeQuiz()">Retake Quiz</button>`;

                $('#results-box').html(html);
            }
        });
    }
    function retakeQuiz() {
        $.ajax({
            url: '/retake',
            type: 'POST',
            success: function(res){
                if(res.success){
                    $('#results-box').hide();
                    $('#quiz-box').show();
                    loadQuestion();
                }
            }
        });
    }

</script>
</body>
</html>
