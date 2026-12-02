@extends('layouts.app')

@section('title', 'Qualitydesk')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Accra</p>
        <h1>Qualitydesk</h1>
        <p>Qualitydesk records a check on a batch, the result, and the defect if it failed.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Quality</a>
        </div>
        <ul><li><strong>Batch</strong> — stored on each Quality Control record.</li><li><strong>Result</strong> — stored on each Quality Control record.</li><li><strong>Defect</strong> — stored on each Quality Control record.</li><li><strong>Checked</strong> — stored on each Quality Control record.</li></ul>
    </div>
</section>
@endsection
