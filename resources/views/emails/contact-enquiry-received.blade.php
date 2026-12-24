<h1>New portfolio enquiry</h1>

<p><strong>Name:</strong> {{ $enquiry->name }}</p>
<p><strong>Email:</strong> {{ $enquiry->email }}</p>

@if ($enquiry->company)
    <p><strong>Company:</strong> {{ $enquiry->company }}</p>
@endif

@if ($enquiry->opportunity)
    <p><strong>Role / opportunity:</strong> {{ $enquiry->opportunity }}</p>
@endif

<p><strong>Message:</strong></p>
<p>{!! nl2br(e($enquiry->message)) !!}</p>
