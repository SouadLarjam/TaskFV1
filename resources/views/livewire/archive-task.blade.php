<div>
    <p>Archives 45</p>
    @if($messagesEreures)
    <p class="alert alert-danger">{{$messagesEreures}}</p>
    @endif
    @foreach($task_archives as $task_archive)
    <div class="card mb-5">
        <div class="card-body">
            <h5 class="card-title">{{$task_archive['title']}}</h5>
            <p class="card-text">{{$task_archive['description']}}</p>
            <small class="text-muted">prévue pour: {{$task_archive['due_date']}}</small>
        </div>

    </div>
    @endforeach
</div>
