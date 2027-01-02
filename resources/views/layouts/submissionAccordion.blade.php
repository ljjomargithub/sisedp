@section('submissionAccordion')
<div class="card">
    <div class="card-header">Submissions</div>
    
    <div class="accordion accordion-item-tree" id="teacherAccordion">
        @forelse($submissions as $teacherName => $teacherSubmissions)
            <div class="accordion-item">

                <h2 class="accordion-header p-0" id="heading{{ $loop->index }}">

                    <button class="accordion-button collapsed"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#collapse{{ $loop->index }}"
                            aria-expanded="false"
                            aria-controls="collapse{{ $loop->index }}">

                        {{ $teacherName }}

                        <span class="badge bg-primary ml-2">
                            {{ $teacherSubmissions->count() }}
                        </span>

                    </button>

                </h2>

                <div id="collapse{{ $loop->index }}"
                    class="accordion-collapse collapse"
                    aria-labelledby="heading{{ $loop->index }}"
                    data-bs-parent="#teacherAccordion">

                    <div class="accordion-body p-0">

                        <ul class="list-group list-group-flush">

                            @foreach($teacherSubmissions as $row)

                                <li class="list-group-item d-flex justify-content-between align-items-center">

                                    <a class="text-dark"
                                    href="{{ route('grade.read', $row->id) }}">
                                        {{ $row->coursecode }}<br />
                                        {{ $row->program }} {{ $row->yrsec }}
                                    </a>

                                    @if ($row->status == "p")
                                        <span class="badge badge-dark badge-pill">Pending</span>
                                    @elseif ($row->status == "v")
                                        <span class="badge badge-primary badge-pill">Verification</span>
                                    @elseif ($row->status == "a")
                                        <span class="badge badge-success badge-pill">Approved</span>
                                    @endif
                                </li>

                            @endforeach

                        </ul>

                    </div>

                </div>

            </div>

        
    @empty
    <ul class="list-group list-group-flush">
        <li class="list-group-item text-muted">
            No submissions found.
        </li>
    </ul>
    @endforelse
    </div>
    
</div>

@show