<h2>
    New Job Posted: {{ $job->title }}
</h2>

<p>
    Congratulations! Your job posting has been successfully created.
</p>

<p>
    <a href="{{ url('/jobs/' . $job->id) }}">View Your Job Listing!</a>
</p>