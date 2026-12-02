@extends('layouts.app')

@section('title', 'Repeatask')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Montreal</p>
        <h1>Repeatask</h1>
        <p>Repeatask stores a task that returns on a cadence, with the last done date and the next one.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Repeat</a>
        </div>
        <ul><li><strong>Task</strong> — stored on each Recurring Tasks record.</li><li><strong>Cadence</strong> — stored on each Recurring Tasks record.</li><li><strong>Last done</strong> — stored on each Recurring Tasks record.</li><li><strong>Next</strong> — stored on each Recurring Tasks record.</li><li><strong>Active</strong> — stored on each Recurring Tasks record.</li></ul>
    </div>
</section>
@endsection
