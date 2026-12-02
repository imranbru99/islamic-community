@extends('layouts.app')

@section('title', 'Nightcircle')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Islam</p>
        <h1>Nightcircle</h1>
        <p>Nightcircle names a halaqa, the book being read after Isha, the host, and the date of the next sitting.</p>
        <p>3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Halaqa</a></div>
        <ul><li><strong>Circle</strong> — recorded on each halaqa row.</li><li><strong>Book</strong> — recorded on each halaqa row.</li><li><strong>Host</strong> — recorded on each halaqa row.</li><li><strong>Next sitting</strong> — recorded on each halaqa row.</li><li><strong>After Isha</strong> — recorded on each halaqa row.</li><li><strong>Seats</strong> — recorded on each halaqa row.</li><li><strong>Topic</strong> — recorded on each halaqa row.</li></ul>
    </div>
</section>
@endsection
