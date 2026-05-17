<!DOCTYPE html>
<html>
<head>
    <title>DevOps Lab Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h2>🚀 My DevOps Pipeline - Lab Task</h2>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach($tasks as $task)
                        <li class="list-group-item">✅ {{ $task }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</body>
</html>