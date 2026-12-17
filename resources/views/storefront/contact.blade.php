@extends('layouts.app')
@section('content')
<div class="pg-hero">
    <div class="container reveal">
        <nav class="pg-crumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>Contact</span></nav>
        <span class="eyebrow">We’re Here to Help</span>
        <h1 class="section-title mb-2">Contact Us</h1>
        <p class="section-sub mb-0" style="margin-left:0;">Have a question about our products or your order? We’d love to hear from you.</p>
    </div>
</div>
@php $wa = preg_replace('/[^0-9]/','',$settings['whatsapp'] ?? ''); @endphp
<div class="container ct-cards reveal">
    <div class="row g-3">
        <div class="col-md-4"><a class="ct-tile" href="tel:{{ preg_replace('/[^0-9+]/','',$settings['phone'] ?? '') }}"><span class="ct-ic"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1A19.5 19.5 0 0 1 5 12.7 19.8 19.8 0 0 1 2.1 4 2 2 0 0 1 4 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.7.7 2.5a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6.1 6.1l1.6-1.3a2 2 0 0 1 2.1-.4c.8.3 1.6.6 2.5.7A2 2 0 0 1 22 17z"/></svg></span><span><small>Call us</small><b>{{ $settings['phone'] ?? '+92 300 0000000' }}</b></span></a></div>
        <div class="col-md-4"><a class="ct-tile" href="mailto:{{ $settings['email'] ?? 'info@nxorganics.com' }}"><span class="ct-ic"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg></span><span><small>Email us</small><b>{{ $settings['email'] ?? 'info@nxorganics.com' }}</b></span></a></div>
        <div class="col-md-4"><a class="ct-tile" @if($wa) href="https://wa.me/{{ $wa }}" target="_blank" @endif><span class="ct-ic"><svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M20.5 11.9a8.5 8.5 0 0 1-12.6 7.4L3 21l1.8-4.7A8.5 8.5 0 1 1 20.5 12z"/></svg></span><span><small>WhatsApp</small><b>Chat with us</b></span></a></div>
    </div>
</div>
<div class="section-pad pt-4">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-7 reveal">
                <div class="contact-card">
                    <h4 class="serif mb-1" style="color:#002A1C;font-size:30px;">Send a Message</h4>
                    <p class="text-muted mb-4">Fill out the form and our team will get back to you soon.</p>
                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label">Name *</label><input name="name" class="form-control" required value="{{ old('name') }}" placeholder="Your name"></div>
                            <div class="col-md-6"><label class="form-label">Email</label><input name="email" type="email" class="form-control" value="{{ old('email') }}" placeholder="you@example.com"></div>
                            <div class="col-md-6"><label class="form-label">Phone</label><input name="phone" class="form-control" value="{{ old('phone') }}" placeholder="03XX XXXXXXX"></div>
                            <div class="col-md-6"><label class="form-label">Subject</label><input name="subject" class="form-control" value="{{ old('subject') }}" placeholder="How can we help?"></div>
                            <div class="col-12"><label class="form-label">Message *</label><textarea name="message" class="form-control" rows="6" required placeholder="Write your message...">{{ old('message') }}</textarea></div>
                            <div class="col-12"><button class="btn btn-nx btn-lg px-4">Send Message</button></div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-5 reveal reveal-delay-2">
                <div class="contact-card ct-side">
                    <h4 class="serif mb-3" style="color:#002A1C;font-size:30px;">Get in Touch</h4>
                    <p style="color:#526057;line-height:1.8;">Reach out for product questions, order help, or general inquiries. We’re happy to assist.</p>
                    <div class="mt-4">
                        <div class="contact-info-item">
                            <div class="contact-info-icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1A19.5 19.5 0 0 1 5 12.7 19.8 19.8 0 0 1 2.1 4 2 2 0 0 1 4 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.7.7 2.5a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6.1 6.1l1.6-1.3a2 2 0 0 1 2.1-.4c.8.3 1.6.6 2.5.7A2 2 0 0 1 22 17z"/></svg></div>
                            <div><div class="small text-muted">Phone</div><div class="fw-semibold" style="color:#002A1C;">{{ $settings['phone'] ?? '+92 300 0000000' }}</div></div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-info-icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M4 4h16v16H4z" fill="none" opacity="0"/><path d="M4 6h16v12H4z"/><path d="m22 6-10 7L2 6"/></svg></div>
                            <div><div class="small text-muted">Email</div><div class="fw-semibold" style="color:#002A1C;">{{ $settings['email'] ?? 'info@nxorganics.com' }}</div></div>
                        </div>
                        <div class="contact-info-item">
                            <div class="contact-info-icon"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 22s7-5.4 7-11.2A7 7 0 0 0 5 10.8C5 16.6 12 22 12 22z"/><circle cx="12" cy="10" r="2.7"/></svg></div>
                            <div><div class="small text-muted">Location</div><div class="fw-semibold" style="color:#002A1C;">{{ $settings['address'] ?? 'Pakistan' }}</div></div>
                        </div>
                    </div>
                    @if(!empty($settings['whatsapp']))
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$settings['whatsapp']) }}" target="_blank" class="btn btn-nx mt-2">Chat on WhatsApp</a>
                    @endif
                    <hr style="border-color:#eadfd2;" class="my-4">
                    <div class="fw-semibold mb-2" style="color:#002A1C;">Why shop with {{ $settings['site_name'] }}?</div>
                    <div class="d-grid gap-2 small" style="color:#526057;">
                        @foreach($settings['promise_points'] as $pt)<div><span style="color:#0B8A44;">&#10003;</span> {{ $pt['text'] ?? '' }}</div>@endforeach
                    </div>
                </div>
            </div>
        </div>
        @if($faqs->count())
        <div class="mt-5 reveal" style="max-width:860px;">
            <h3 class="serif mb-3" style="color:#002A1C;">Frequently Asked Questions</h3>
            <div class="accordion" id="faqAccordion">
                @foreach($faqs as $faq)
                <div class="accordion-item">
                    <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $faq->id }}">{{ $faq->question }}</button></h2>
                    <div id="faq{{ $faq->id }}" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">{!! nl2br(e($faq->answer)) !!}</div></div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
