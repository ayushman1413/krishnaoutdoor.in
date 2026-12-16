@extends('web.layouts.app')

@section('css-bundle', 'site')

@section('body-class', 'inner-page')
@section('nav', '')

@section('web-head')
<style>
.privacy-policy { padding: 80px 0 60px; }
.privacy-policy h1 { font-family: 'Aileron', Inter, Arial, sans-serif; font-size: 36px; font-weight: 800; color: #111; margin: 0 0 10px; }
.privacy-policy .pp-updated { color: #888; font-size: 13px; margin-bottom: 36px; display: block; }
.privacy-policy h2 { font-family: 'Aileron', Inter, Arial, sans-serif; font-size: 20px; font-weight: 700; color: #111; margin: 32px 0 10px; }
.privacy-policy p, .privacy-policy li { font-family: Inter, Arial, sans-serif; font-size: 15px; line-height: 1.7; color: #444; margin: 0 0 12px; }
.privacy-policy ul { padding-left: 20px; margin: 0 0 16px; }
.privacy-policy a { color: #d32634; text-decoration: underline; }
@media (max-width: 600px) {
    .privacy-policy { padding: 60px 0 40px; }
    .privacy-policy h1 { font-size: 26px; }
    .privacy-policy h2 { font-size: 17px; }
    .privacy-policy p, .privacy-policy li { font-size: 14px; }
}
</style>
@endsection

@section('web-section')
<main class="kr-page">
<section class="privacy-policy">
<div class="container">

<h1>Privacy Policy</h1>
<span class="pp-updated"><strong>Krishna Communication Outdoor (&ldquo;Krishna Outdoor&rdquo;)</strong> | krishnaoutdoor.in &mdash; Last updated: December 2026</span>

<p>We respect your privacy. This page explains, in short, what information we collect through krishnaoutdoor.in (&ldquo;Website&rdquo;) and how we use it. By using the Website or submitting your details, you agree to this Policy.</p>

<h2>1. What We Collect</h2>
<!--cms:skip-->
<ul>
<li><strong>Enquiry form:</strong> your name, company name, mobile number, email, the service you need and your message.</li>
<li><strong>Career page:</strong> your resume and application details.</li>
<li><strong>Automatically:</strong> IP address, browser, device and pages visited, through cookies and Google Analytics.</li>
</ul>
<!--/cms:skip-->
<p>We do not ask for passwords, card PINs or government ID numbers through the Website.</p>

<h2>2. How We Use It</h2>
<p>We use your information to reply to your enquiry, prepare quotations and media plans, manage our services and bookings, review job applications and improve the Website. With your permission, we may also send emails, WhatsApp messages or SMS about our services. You can stop these anytime by using the unsubscribe link, replying STOP, or writing to <a href="mailto:info@krishnaoutdoor.in">info@krishnaoutdoor.in</a>.</p>

<h2>3. Sharing</h2>
<p>We do not sell your information. We share it only with service providers who help run our Website and business (such as developers, hosting and email tools), with associate companies, media owners or authorities where needed for your campaign, and where required by law.</p>

<h2>4. Security and Storage</h2>
<p>We take reasonable steps to protect your information and keep it only as long as needed. No online system is completely secure, so we cannot guarantee absolute security.</p>

<h2>5. Your Rights</h2>
<p>You can write to us to see, correct or delete your information, or to withdraw your permission, as per Indian law including the Digital Personal Data Protection Act, 2023. Job applicants can ask us to remove their resume at any time. We do not knowingly collect information from anyone under 18.</p>

<h2>6. Changes</h2>
<p>We may update this Policy from time to time. The latest version will always be on this page.</p>

<h2>7. Contact Us</h2>
<p>For any question, request or complaint about your personal information, please contact:</p>
<!--cms:skip-->
<p>
<strong>Krishna Communication Outdoor</strong><br>
403-404 Aakansha, Opp. Vadilal House,<br>
Nr. Navrangpura Railway Crossing, Navrangpura,<br>
Ahmedabad &ndash; 380009, Gujarat, India.<br>
Phone: <a href="tel:+917926469292">079-26469292</a><br>
Email: <a href="mailto:info@krishnaoutdoor.in">info@krishnaoutdoor.in</a><br>
Website: <a href="https://krishnaoutdoor.in">krishnaoutdoor.in</a>
</p>
<!--/cms:skip-->

</div>
</section>
</main>
@endsection
