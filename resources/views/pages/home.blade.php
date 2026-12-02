@extends('layouts.app')

@section('title', 'Deencast')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Islam</p>
        <h1>Deencast</h1>
        <p>Deencast queues a lesson, the speaker, the fiqh or seerah topic, and the minute you had reached when you stopped.</p>
        <p>3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Lessons</a></div>
        <ul><li><strong>Lesson</strong> — recorded on each lessons row.</li><li><strong>Speaker</strong> — recorded on each lessons row.</li><li><strong>Topic</strong> — recorded on each lessons row.</li><li><strong>Heard</strong> — recorded on each lessons row.</li><li><strong>Minute</strong> — recorded on each lessons row.</li><li><strong>Finished</strong> — recorded on each lessons row.</li><li><strong>Takeaway</strong> — recorded on each lessons row.</li></ul>
    </div>
</section>
@endsection
