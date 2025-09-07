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

<!-- Step 1: Enter Name -->
<div id="welcome-box" class="card {{ $continue ? 'hidden' : '' }}">
    <h2>Welcome to Laravel Quiz</h2>
    <form id="startForm">
        @csrf
        <input type="text" name="name" placeholder="Enter your name" required>
        <button type="submit">Start Quiz</button>
    </form>
</div>

<!-- Step 2: Quiz Box -->
<div id="quiz-box" class="card {{ $continue ? '' : 'hidden' }}"></div>

<!-- Step 3: Results Box -->
<div id="results-box" class="card hidden"></div>

<script>
    // If user already started quiz, load question immediately
    @if($continue)
    loadQuestion();
    @endif
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
    });
    // Start Quiz (AJAX, no reload)
    $('#startForm').submit(function(e){
        e.preventDefault();
        $.post('/start', $(this).serialize(), function(res){
            if(res.success){
                $('#welcome-box').hide();
                $('#quiz-box').show();
                loadQuestion();
            }
        });
    });

    // Load question via AJAX
    function loadQuestion() {
        $.get('/question', function(res){
            if(res.done){
                loadResults(res.redirect);
            } else {
                $('#quiz-box').html(res.html);
            }
        });
    }

    // Submit answer via AJAX
    function submitAnswer(form) {
        $.post('/answer', $(form).serialize(), function(){
            loadQuestion();
        });
        return false;
    }

    // Skip question
    function skipQuestion(qid) {
        $.post('/answer', {
            _token:'{{ csrf_token() }}',
            question_id: qid,
            answer_id: null
        }, function(){
            loadQuestion();
        });
    }

    // Load results via AJAX
    function loadResults(url) {
        $.get(url, function(res){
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
        });
    }

    function retakeQuiz() {
        $.post('/retake', function(res){
            if(res.success){
                $('#results-box').hide();
                $('#quiz-box').show();
                loadQuestion();
            }
        });
    }

</script>
</body>
</html>
