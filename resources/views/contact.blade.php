@extends('layouts.app')

@section('title', 'Contact - CareerBridge')

@section('content')
<div class="row g-4">
    <div class="col-lg-5">
        <span class="cb-kicker">Get in touch</span>
        <h1 class="cb-section-title mt-2">Contact Us</h1>
        <p class="text-muted">Have questions about CareerBridge? We would love to hear from you.</p>

        <ul class="list-unstyled mt-4">
            <li class="mb-3 d-flex gap-3">
                <span class="cb-icon mb-0" style="width:44px;height:44px;font-size:1.2rem">&#9993;</span>
                <div><strong>Email</strong><br><span class="text-muted">support@careerbridge.test</span></div>
            </li>
            <li class="mb-3 d-flex gap-3">
                <span class="cb-icon mb-0" style="width:44px;height:44px;font-size:1.2rem">&#9742;</span>
                <div><strong>Phone</strong><br><span class="text-muted">+91 98765 43210</span></div>
            </li>
            <li class="mb-3 d-flex gap-3">
                <span class="cb-icon mb-0" style="width:44px;height:44px;font-size:1.2rem">&#128205;</span>
                <div><strong>Address</strong><br><span class="text-muted">Innovation Park, Pune, Maharashtra 411001</span></div>
            </li>
        </ul>
    </div>

    <div class="col-lg-7">
        <div class="cb-card p-4">
            <h5 class="fw-bold mb-4">Send us a message</h5>
            <form method="POST" action="{{ url('/contact') }}">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Message</label>
                    <textarea name="message" rows="4" class="form-control" required></textarea>
                </div>
                <button class="btn btn-cb">Send Message</button>
            </form>
        </div>
    </div>
</div>
@endsection