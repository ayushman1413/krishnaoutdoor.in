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
<span class="pp-updated">Last updated: {{ date('F j, Y') }}</span>

<p>Krishna Outdoor ("we", "our", "us") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose and safeguard your information when you visit our website <strong>krishnaoutdoor.in</strong> or interact with our services.</p>

<h2>1. Information We Collect</h2>
<p>We may collect personal information that you voluntarily provide when you:</p>
<ul>
<li>Fill out an enquiry or contact form (name, email, phone number, company name)</li>
<li>Use our Krishna AI chatbot</li>
<li>Apply for a career through our careers page</li>
<li>Subscribe to newsletters or marketing communications</li>
</ul>
<p>We also automatically collect certain technical data such as IP address, browser type, device type, pages visited and time spent on pages through cookies and analytics tools.</p>

<h2>2. How We Use Your Information</h2>
<p>We use collected information to:</p>
<ul>
<li>Respond to your enquiries and provide requested services</li>
<li>Send you relevant advertising solutions and campaign proposals</li>
<li>Improve our website, services and user experience</li>
<li>Analyse website traffic and usage patterns</li>
<li>Comply with legal obligations</li>
</ul>

<h2>3. Sharing of Information</h2>
<p>We do not sell, trade or rent your personal information to third parties. We may share information with:</p>
<ul>
<li>Trusted service providers who assist us in operating our website and conducting our business (e.g. analytics, email services)</li>
<li>Legal authorities when required by law or to protect our rights</li>
</ul>

<h2>4. Cookies and Tracking</h2>
<p>Our website uses cookies and similar tracking technologies (Google Analytics, Google Tag Manager, Facebook Pixel) to understand how visitors interact with our site. You can control cookie preferences through your browser settings.</p>

<h2>5. Data Security</h2>
<p>We implement appropriate technical and organisational measures to protect your personal information against unauthorised access, alteration, disclosure or destruction. However, no method of transmission over the internet is 100% secure.</p>

<h2>6. Third-Party Links</h2>
<p>Our website may contain links to third-party websites. We are not responsible for the privacy practices or content of those sites. We encourage you to review their privacy policies.</p>

<h2>7. Your Rights</h2>
<p>You have the right to:</p>
<ul>
<li>Access the personal data we hold about you</li>
<li>Request correction or deletion of your data</li>
<li>Opt out of marketing communications</li>
<li>Withdraw consent at any time</li>
</ul>

<h2>8. Children's Privacy</h2>
<p>Our services are not directed to individuals under the age of 18. We do not knowingly collect personal information from children.</p>

<h2>9. Changes to This Policy</h2>
<p>We may update this Privacy Policy from time to time. Changes will be posted on this page with an updated date. We encourage you to review this page periodically.</p>

<h2>10. Contact Us</h2>
<p>If you have questions about this Privacy Policy or wish to exercise your rights, contact us at:</p>
<p>
<strong>Krishna Outdoor</strong><br>
Email: <a href="mailto:info@krishnaoutdoor.in">info@krishnaoutdoor.in</a><br>
Phone: <a href="tel:+919879616411">+91 98796 16411</a><br>
Address: Aakanksha Complex, 403-404, Netaji Rd, Navrangpura, Ahmedabad, Gujarat – 380009, India.
</p>

</div>
</section>
</main>
@endsection
