<h1>Job Listing</h1>

@foreach ($jobs as $job)
    <div style="margin-bottom: 20px;">
        
        <h2>
            <a href="/jobs/{{ $job->id }}">
                {{ $job->title }}
            </a>
        </h2>

        <p><strong>Company:</strong> {{ $job->company }}</p>
        <p><strong>Location:</strong> {{ $job->location }}</p>
        <p><strong>Salary:</strong> {{ $job->salary }}</p>

        <p>{{ $job->description }}</p>

    </div>

    <hr>
@endforeach